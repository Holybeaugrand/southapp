<?php

namespace App\Http\Controllers;

use App\Models\WebAuthnCredential;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebAuthnController extends Controller
{
    private function rpId(): string
    {
        return parse_url(config('app.url'), PHP_URL_HOST) ?? 'localhost';
    }

    private function origin(): string
    {
        return rtrim(config('app.url'), '/');
    }

    // ── Registration ─────────────────────────────────────────────────────────

    public function registerChallenge(Request $request)
    {
        $user      = $request->user();
        $challenge = Str::random(32);

        session(['webauthn.register_challenge' => base64_encode($challenge)]);

        return response()->json([
            'challenge'        => base64url_encode($challenge),
            'rp'               => ['name' => config('app.name'), 'id' => $this->rpId()],
            'user'             => [
                'id'          => base64url_encode((string) $user->id),
                'name'        => $user->email,
                'displayName' => $user->name,
            ],
            'pubKeyCredParams' => [
                ['type' => 'public-key', 'alg' => -7],  // ES256
                ['type' => 'public-key', 'alg' => -257], // RS256
            ],
            'authenticatorSelection' => [
                'authenticatorAttachment' => 'platform',
                'userVerification'        => 'required',
            ],
            'timeout'          => 60000,
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'id'       => 'required|string',
            'rawId'    => 'required|string',
            'response' => 'required|array',
            'type'     => 'required|string|in:public-key',
        ]);

        $user              = $request->user();
        $storedChallenge   = session('webauthn.register_challenge');
        $response          = $request->input('response');

        if (!$storedChallenge) {
            return response()->json(['error' => 'Challenge expired.'], 400);
        }

        // Verify clientDataJSON
        $clientDataJson = base64url_decode($response['clientDataJSON'] ?? '');
        $clientData     = json_decode($clientDataJson, true);

        if (!$clientData) {
            return response()->json(['error' => 'Invalid client data.'], 400);
        }

        $receivedChallenge = $clientData['challenge'] ?? '';
        $expectedChallenge = base64url_encode(base64_decode($storedChallenge));

        if (!hash_equals($expectedChallenge, $receivedChallenge)) {
            return response()->json(['error' => 'Challenge mismatch.'], 400);
        }

        if (($clientData['type'] ?? '') !== 'webauthn.create') {
            return response()->json(['error' => 'Invalid operation type.'], 400);
        }

        $receivedOrigin = $clientData['origin'] ?? '';
        if ($receivedOrigin !== $this->origin()) {
            return response()->json(['error' => 'Origin mismatch.'], 400);
        }

        // Extract authenticatorData from attestationObject
        $attestationObject = base64url_decode($response['attestationObject'] ?? '');
        $authData          = $this->extractAuthData($attestationObject);

        if (!$authData) {
            return response()->json(['error' => 'Invalid attestation.'], 400);
        }

        // Extract credentialId and publicKey from authData
        $credentialId = $request->input('rawId');
        $publicKey    = base64url_encode($authData['credentialPublicKey'] ?? '');

        session()->forget('webauthn.register_challenge');

        $credential = WebAuthnCredential::create([
            'user_id'       => $user->id,
            'credential_id' => $credentialId,
            'public_key'    => $publicKey,
            'sign_count'    => $authData['signCount'] ?? 0,
            'device_name'   => $this->detectDeviceName($request),
            'aaguid'        => $authData['aaguid'] ?? null,
            'is_active'     => true,
            'last_used_at'  => now(),
        ]);

        return response()->json(['success' => true, 'id' => $credential->id]);
    }

    // ── Authentication ────────────────────────────────────────────────────────

    public function authChallenge(Request $request)
    {
        $user        = $request->user();
        $challenge   = Str::random(32);
        $credentials = $user->webAuthnCredentials()->active()->get();

        if ($credentials->isEmpty()) {
            return response()->json(['error' => 'No biometric credentials registered.'], 404);
        }

        session(['webauthn.auth_challenge' => base64_encode($challenge)]);

        $allowCredentials = $credentials->map(fn($c) => [
            'type'       => 'public-key',
            'id'         => $c->credential_id,
            'transports' => ['internal'],
        ])->values()->all();

        return response()->json([
            'challenge'        => base64url_encode($challenge),
            'rpId'             => $this->rpId(),
            'allowCredentials' => $allowCredentials,
            'userVerification' => 'required',
            'timeout'          => 60000,
        ]);
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'id'       => 'required|string',
            'rawId'    => 'required|string',
            'response' => 'required|array',
            'type'     => 'required|string|in:public-key',
        ]);

        $user            = $request->user();
        $storedChallenge = session('webauthn.auth_challenge');
        $response        = $request->input('response');

        if (!$storedChallenge) {
            return response()->json(['error' => 'Challenge expired.'], 400);
        }

        $clientDataJson = base64url_decode($response['clientDataJSON'] ?? '');
        $clientData     = json_decode($clientDataJson, true);

        if (!$clientData) {
            return response()->json(['error' => 'Invalid client data.'], 400);
        }

        // Verify challenge
        $receivedChallenge = $clientData['challenge'] ?? '';
        $expectedChallenge = base64url_encode(base64_decode($storedChallenge));

        if (!hash_equals($expectedChallenge, $receivedChallenge)) {
            return response()->json(['error' => 'Challenge mismatch.'], 400);
        }

        if (($clientData['type'] ?? '') !== 'webauthn.get') {
            return response()->json(['error' => 'Invalid operation type.'], 400);
        }

        if (($clientData['origin'] ?? '') !== $this->origin()) {
            return response()->json(['error' => 'Origin mismatch.'], 400);
        }

        // Find credential
        $credentialId = $request->input('rawId');
        $credential   = $user->webAuthnCredentials()
            ->active()
            ->where('credential_id', $credentialId)
            ->first();

        if (!$credential) {
            return response()->json(['error' => 'Credential not found.'], 404);
        }

        // Verify authenticatorData flags (user present + user verified)
        $authDataBytes = base64url_decode($response['authenticatorData'] ?? '');
        $flags         = ord($authDataBytes[32] ?? "\x00");
        $userPresent   = ($flags & 0x01) !== 0;
        $userVerified  = ($flags & 0x04) !== 0;

        if (!$userPresent || !$userVerified) {
            return response()->json(['error' => 'User presence/verification failed.'], 400);
        }

        session()->forget('webauthn.auth_challenge');

        $newSignCount = unpack('N', substr($authDataBytes, 33, 4))[1] ?? 0;
        $credential->recordUsed($newSignCount);

        return response()->json(['success' => true]);
    }

    public function removeCredential(Request $request, WebAuthnCredential $webAuthnCredential)
    {
        if ($webAuthnCredential->user_id !== $request->user()->id) {
            abort(403);
        }

        $webAuthnCredential->update(['is_active' => false]);

        return back()->with('success', 'Biometric credential removed.');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function extractAuthData(string $attestationObject): ?array
    {
        // Minimal CBOR decode to extract authData from attestationObject
        // The attestation object is CBOR-encoded. We need the authData field.
        try {
            $decoded = $this->cborDecode($attestationObject);
            $authDataBytes = $decoded['authData'] ?? null;
            if (!$authDataBytes) return null;

            // Parse authData structure
            if (strlen($authDataBytes) < 37) return null;

            $rpIdHash  = substr($authDataBytes, 0, 32);
            $flags     = ord($authDataBytes[32]);
            $signCount = unpack('N', substr($authDataBytes, 33, 4))[1];

            $result = [
                'rpIdHash'  => bin2hex($rpIdHash),
                'flags'     => $flags,
                'signCount' => $signCount,
            ];

            // Extract AAGUID (bytes 37-52)
            if (strlen($authDataBytes) > 55) {
                $aaguidBytes = substr($authDataBytes, 37, 16);
                $result['aaguid'] = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($aaguidBytes), 4));

                // Extract credentialId length (bytes 53-54)
                $credIdLen = unpack('n', substr($authDataBytes, 53, 2))[1];

                // Extract credentialPublicKey (after credentialId)
                $pubKeyStart = 55 + $credIdLen;
                $result['credentialPublicKey'] = substr($authDataBytes, $pubKeyStart);
            }

            return $result;
        } catch (\Throwable) {
            return null;
        }
    }

    private function cborDecode(string $data): array
    {
        // Minimal CBOR decoder for WebAuthn attestation object
        // Only handles maps and byte strings (sufficient for attestation)
        $pos    = 0;
        $result = [];

        $initialByte = ord($data[$pos++]);
        $majorType   = ($initialByte >> 5) & 0x07;
        $addInfo     = $initialByte & 0x1f;

        if ($majorType !== 5) return []; // Expect map

        $count = $addInfo < 24 ? $addInfo : ($addInfo === 24 ? ord($data[$pos++]) : 0);

        for ($i = 0; $i < $count; $i++) {
            // Read key (text string)
            $keyByte    = ord($data[$pos++]);
            $keyMajor   = ($keyByte >> 5) & 0x07;
            $keyAddInfo = $keyByte & 0x1f;

            if ($keyMajor !== 3) { $pos += $keyAddInfo; continue; }
            $keyLen = $keyAddInfo < 24 ? $keyAddInfo : ord($data[$pos++]);
            $key    = substr($data, $pos, $keyLen);
            $pos   += $keyLen;

            // Read value
            $valByte    = ord($data[$pos++]);
            $valMajor   = ($valByte >> 5) & 0x07;
            $valAddInfo = $valByte & 0x1f;

            if ($valMajor === 2) {
                // Byte string
                $valLen = $valAddInfo < 24 ? $valAddInfo : ($valAddInfo === 24 ? ord($data[$pos++]) : unpack('n', substr($data, $pos, 2))[1] + ($pos += 2) * 0);
                $result[$key] = substr($data, $pos, $valLen);
                $pos += $valLen;
            } elseif ($valMajor === 3) {
                // Text string
                $valLen = $valAddInfo < 24 ? $valAddInfo : ord($data[$pos++]);
                $result[$key] = substr($data, $pos, $valLen);
                $pos += $valLen;
            } elseif ($valMajor === 5) {
                // Nested map — skip
                $nCount = $valAddInfo < 24 ? $valAddInfo : ord($data[$pos++]);
                for ($j = 0; $j < $nCount * 2; $j++) {
                    $b = ord($data[$pos++]);
                    $bLen = ($b & 0x1f);
                    if ($bLen < 24) $pos += $bLen;
                    else $pos += ord($data[$pos++]);
                }
            }
        }

        return $result;
    }

    private function detectDeviceName(Request $request): string
    {
        $ua = $request->header('User-Agent', '');
        if (str_contains($ua, 'iPhone'))  return 'iPhone';
        if (str_contains($ua, 'iPad'))    return 'iPad';
        if (str_contains($ua, 'Android')) return 'Android Device';
        if (str_contains($ua, 'Mac'))     return 'Mac';
        if (str_contains($ua, 'Windows')) return 'Windows PC';
        return 'Unknown Device';
    }
}

// ── Helper functions ─────────────────────────────────────────────────────────

if (!function_exists('base64url_encode')) {
    function base64url_encode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}

if (!function_exists('base64url_decode')) {
    function base64url_decode(string $data): string
    {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', (4 - strlen($data) % 4) % 4));
    }
}
