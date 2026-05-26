<?php

namespace App\Http\Controllers;

use App\Services\Otp\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class OtpController extends Controller
{
    public function show(Request $request, OtpService $otp)
    {
        return view('otp.challenge', $otp->pagePayload($request));
    }

    public function verify(Request $request, OtpService $otp)
    {
        $validator = Validator::make($request->all(), [
            'code' => ['required', 'digits_between:4,8'],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                throw new ValidationException($validator);
            }
            $request->session()->put('otp.state', 'verify_error');
            $request->session()->put('otp.message', $validator->errors()->first('code'));
            return redirect()->route('otp.show');
        }

        $data = $validator->validated();

        try {
            $challenge = $otp->verifyCurrent($request, $data['code']);
            $result    = $otp->finalize($request, $challenge);
        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                throw $e;
            }
            $firstError = collect($e->errors())->flatten()->first() ?? 'Verification failed.';
            $request->session()->put('otp.state', 'verify_error');
            $request->session()->put('otp.message', $firstError);
            return redirect()->route('otp.show');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $result['message'],
                'next_url' => $result['next_url'],
                'state' => 'success',
            ]);
        }

        return redirect()->route('otp.show');
    }

    public function resend(Request $request, OtpService $otp)
    {
        try {
            $result = $otp->resendCurrent($request);
        } catch (ValidationException $e) {
            $error = collect($e->errors())->flatten()->first() ?? 'Unable to resend code right now.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $error], 422);
            }
            return redirect()->route('otp.show')->with('error', $error);
        }

        $message = $result['delivered']
            ? 'A fresh code has been sent.'
            : 'The code was refreshed, but delivery reported an issue. Please try again.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'delivered' => $result['delivered'],
                'delivery_message' => $result['delivery_message'],
                'payload' => $otp->pagePayload($request),
            ]);
        }

        return redirect()->route('otp.show')->with('success', $message);
    }
}
