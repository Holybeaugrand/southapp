<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoListingImagesSeeder extends Seeder
{
    public function run(): void
    {
        // Map listing titles (partial match) to themed placeholder images
        // Using picsum.photos with seed for consistent, relevant-looking images
        $imageMap = [
            'iPhone'      => ['seed' => 'iphone15',   'seeds' => ['iphone15', 'iphone15b', 'iphone15c']],
            'Samsung'     => ['seed' => 'samsung24',   'seeds' => ['samsung24', 'samsung24b', 'samsung24c']],
            'MacBook'     => ['seed' => 'macbookair',  'seeds' => ['macbookair', 'macbookpro', 'laptop3']],
            'Toyota'      => ['seed' => 'toyotacar',   'seeds' => ['toyotacar', 'carside', 'carint']],
            'Leather'     => ['seed' => 'jacket1',     'seeds' => ['jacket1', 'jacket2', 'fashion3']],
            'Sofa'        => ['seed' => 'sofa1',       'seeds' => ['sofa1', 'sofa2', 'livingroom']],
            'PlayStation' => ['seed' => 'ps5console',  'seeds' => ['ps5console', 'gaming2', 'games3']],
            'Jordan'      => ['seed' => 'sneakers1',   'seeds' => ['sneakers1', 'sneakers2', 'shoes3']],
            'Hair'        => ['seed' => 'hairstyle',   'seeds' => ['hairstyle', 'braids2', 'salon3']],
            'Catering'    => ['seed' => 'africanfood', 'seeds' => ['africanfood', 'congofood', 'platter']],
            'TV'          => ['seed' => 'smarttv',     'seeds' => ['smarttv', 'tv2setup', 'tvscreen']],
            'Stroller'    => ['seed' => 'stroller1',   'seeds' => ['stroller1', 'babygear', 'stroller3']],
        ];

        $listings = Listing::doesntHave('images')->get();
        $this->command->info("Found {$listings->count()} listings without images.");

        foreach ($listings as $listing) {
            $config = null;
            foreach ($imageMap as $keyword => $cfg) {
                if (stripos($listing->title, $keyword) !== false) {
                    $config = $cfg;
                    break;
                }
            }

            if (! $config) {
                $config = ['seeds' => ['default1', 'default2', 'default3']];
            }

            $dir = 'listings/' . $listing->id;
            Storage::disk('public')->makeDirectory($dir);

            foreach ($config['seeds'] as $i => $seed) {
                $url = "https://picsum.photos/seed/{$seed}/800/600";
                $this->command->info("  Downloading image for: {$listing->title} ({$seed})...");

                try {
                    $ctx = stream_context_create([
                        'http' => ['timeout' => 15, 'follow_location' => true],
                        'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
                    ]);
                    $imageData = @file_get_contents($url, false, $ctx);

                    if (! $imageData) {
                        $this->command->warn("    Could not download, creating placeholder...");
                        $imageData = $this->generatePlaceholder($listing->title, $seed);
                    }

                    $filename = "{$dir}/demo_{$seed}.jpg";
                    Storage::disk('public')->put($filename, $imageData);

                    ListingImage::create([
                        'listing_id' => $listing->id,
                        'path'       => $filename,
                        'is_cover'   => $i === 0,
                        'sort_order' => $i,
                    ]);

                    $this->command->info("    ✓ Saved: {$filename}");
                } catch (\Exception $e) {
                    $this->command->error("    ✗ Failed: {$e->getMessage()}");
                }
            }
        }

        $this->command->info('Done! ' . ListingImage::count() . ' total images now.');
    }

    private function generatePlaceholder(string $title, string $seed): string
    {
        $colors = ['E8D5D5', 'D5E0E8', 'D5E8D8', 'E8E2D5', 'DDD5E8', 'E8D5DF'];
        $bg = $colors[crc32($seed) % count($colors)];
        $label = urlencode(substr($title, 0, 30));

        $url = "https://placehold.co/800x600/{$bg}/555555?text={$label}";
        $ctx = stream_context_create([
            'http' => ['timeout' => 10],
            'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $data = @file_get_contents($url, false, $ctx);

        if ($data) {
            return $data;
        }

        // Last resort: create a tiny valid JPEG-like image via GD if available
        if (function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(800, 600);
            $bgColor = imagecolorallocate($img, hexdec(substr($bg, 0, 2)), hexdec(substr($bg, 2, 2)), hexdec(substr($bg, 4, 2)));
            imagefill($img, 0, 0, $bgColor);
            $textColor = imagecolorallocate($img, 100, 100, 100);
            $text = substr($title, 0, 30);
            $x = max(10, (800 - strlen($text) * 9) / 2);
            imagestring($img, 5, (int) $x, 280, $text, $textColor);
            ob_start();
            imagejpeg($img, null, 85);
            $data = ob_get_clean();
            imagedestroy($img);
            return $data;
        }

        return '';
    }
}
