<?php

namespace Database\Seeders;

use App\Models\Business;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoBusinessImagesSeeder extends Seeder
{
    public function run(): void
    {
        // Map business names (partial match) to themed placeholder images
        $imageMap = [
            'Kitchen'        => ['seed' => 'restaurant1',  'seeds' => ['restaurant1', 'africanfood', 'kitchen']],
            'Braids'         => ['seed' => 'hairsalon1',   'seeds' => ['hairsalon1', 'braids', 'beautysalon']],
            'Tech Repairs'   => ['seed' => 'phonerepair',  'seeds' => ['phonerepair', 'laptoprepair', 'techshop']],
            'Fashion'        => ['seed' => 'africanfashion', 'seeds' => ['africanfashion', 'clothingstore', 'waxprint']],
            'Transport'      => ['seed' => 'transport1',   'seeds' => ['transport1', 'movingtruck', 'delivery']],
            'Tutors'         => ['seed' => 'tutoring1',    'seeds' => ['tutoring1', 'education', 'students']],
            'DJ'             => ['seed' => 'djevents1',    'seeds' => ['djevents1', 'party', 'sound']],
            'Home Services'  => ['seed' => 'plumber1',     'seeds' => ['plumber1', 'handyman', 'homeservice']],
        ];

        $businesses = Business::all();
        $this->command->info("Found {$businesses->count()} businesses.");

        foreach ($businesses as $business) {
            // Skip if already has logo
            if ($business->logo) {
                $this->command->info("Skipping {$business->name} (already has logo).");
                continue;
            }

            $config = null;
            foreach ($imageMap as $keyword => $cfg) {
                if (stripos($business->name, $keyword) !== false) {
                    $config = $cfg;
                    break;
                }
            }

            if (! $config) {
                $config = ['seeds' => ['business1', 'business2', 'business3']];
            }

            $seed = $config['seeds'][0];
            $dir = 'businesses/' . $business->id;
            Storage::disk('public')->makeDirectory($dir);

            // Download logo image
            $url = "https://picsum.photos/seed/{$seed}/400/400";
            $this->command->info("  Downloading logo for: {$business->name} ({$seed})...");

            try {
                $ctx = stream_context_create([
                    'http' => ['timeout' => 15, 'follow_location' => true],
                    'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
                ]);
                $imageData = @file_get_contents($url, false, $ctx);

                if (! $imageData) {
                    $this->command->warn("    Could not download, creating placeholder...");
                    $imageData = $this->generatePlaceholder($business->name, $seed);
                }

                $filename = "{$dir}/logo.jpg";
                Storage::disk('public')->put($filename, $imageData);

                // Update business with logo path
                $business->update(['logo' => $filename]);

                $this->command->info("    ✓ Saved: {$filename}");
            } catch (\Exception $e) {
                $this->command->error("    ✗ Failed: {$e->getMessage()}");
            }
        }

        $this->command->info('Done! Business logos assigned.');
    }

    private function generatePlaceholder(string $name, string $seed): string
    {
        $colors = ['E8D5D5', 'D5E0E8', 'D5E8D8', 'E8E2D5', 'DDD5E8', 'E8D5DF'];
        $bg = $colors[crc32($seed) % count($colors)];
        $label = urlencode(substr(Str::initials($name), 0, 3));

        $url = "https://placehold.co/400x400/{$bg}/555555?text={$label}";
        $ctx = stream_context_create([
            'http' => ['timeout' => 10],
            'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $data = @file_get_contents($url, false, $ctx);

        if ($data) {
            return $data;
        }

        // Last resort: create a tiny valid JPEG via GD
        if (function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(400, 400);
            $bgColor = imagecolorallocate($img, hexdec(substr($bg, 0, 2)), hexdec(substr($bg, 2, 2)), hexdec(substr($bg, 4, 2)));
            imagefill($img, 0, 0, $bgColor);
            $textColor = imagecolorallocate($img, 100, 100, 100);
            $text = substr($name, 0, 3);
            $x = max(10, (400 - strlen($text) * 10) / 2);
            imagestring($img, 5, (int) $x, 190, $text, $textColor);
            ob_start();
            imagejpeg($img, null, 85);
            $data = ob_get_clean();
            imagedestroy($img);
            return $data;
        }

        return '';
    }
}
