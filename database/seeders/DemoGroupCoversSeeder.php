<?php

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoGroupCoversSeeder extends Seeder
{
    public function run(): void
    {
        // Map group titles (partial match) to themed placeholder images
        $imageMap = [
            'Community'      => ['seed' => 'community1',   'seeds' => ['community1', 'peoplegathering', 'culture']],
            'Professionals'  => ['seed' => 'networking1',  'seeds' => ['networking1', 'businessmeeting', 'professional']],
            'Students'       => ['seed' => 'students1',    'seeds' => ['students1', 'university', 'studying']],
            'Football'       => ['seed' => 'football1',    'seeds' => ['football1', 'soccer', 'sports']],
            'Language'       => ['seed' => 'language1',    'seeds' => ['language1', 'learning', 'books']],
            'Gospel'         => ['seed' => 'choir1',       'seeds' => ['choir1', 'gospel', 'worship']],
            'Mothers'        => ['seed' => 'mothers1',     'seeds' => ['mothers1', 'family', 'parenting']],
            'Dance'          => ['seed' => 'dance1',       'seeds' => ['dance1', 'rumba', 'africandance']],
        ];

        $groups = Group::all();
        $this->command->info("Found {$groups->count()} groups.");

        foreach ($groups as $group) {
            // Skip if already has cover
            if ($group->cover_image) {
                $this->command->info("Skipping {$group->title} (already has cover).");
                continue;
            }

            $config = null;
            foreach ($imageMap as $keyword => $cfg) {
                if (stripos($group->title, $keyword) !== false) {
                    $config = $cfg;
                    break;
                }
            }

            if (! $config) {
                $config = ['seeds' => ['group1', 'group2', 'group3']];
            }

            $seed = $config['seeds'][0];
            $dir = 'groups/' . $group->id;
            Storage::disk('public')->makeDirectory($dir);

            // Download cover image (wide format for hero display)
            $url = "https://picsum.photos/seed/{$seed}/1200/600";
            $this->command->info("  Downloading cover for: {$group->title} ({$seed})...");

            try {
                $ctx = stream_context_create([
                    'http' => ['timeout' => 15, 'follow_location' => true],
                    'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
                ]);
                $imageData = @file_get_contents($url, false, $ctx);

                if (! $imageData) {
                    $this->command->warn("    Could not download, creating placeholder...");
                    $imageData = $this->generatePlaceholder($group->title, $seed);
                }

                $filename = "{$dir}/cover.jpg";
                Storage::disk('public')->put($filename, $imageData);

                // Update group with cover path
                $group->update(['cover_image' => $filename]);

                $this->command->info("    ✓ Saved: {$filename}");
            } catch (\Exception $e) {
                $this->command->error("    ✗ Failed: {$e->getMessage()}");
            }
        }

        $this->command->info('Done! Group covers assigned.');
    }

    private function generatePlaceholder(string $title, string $seed): string
    {
        $colors = ['E8D5D5', 'D5E0E8', 'D5E8D8', 'E8E2D5', 'DDD5E8', 'E8D5DF', 'F0E8D5', 'D5E8E0'];
        $bg = $colors[crc32($seed) % count($colors)];
        $label = urlencode(substr($title, 0, 40));

        $url = "https://placehold.co/1200x600/{$bg}/555555?text={$label}";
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
            $img = imagecreatetruecolor(1200, 600);
            $bgColor = imagecolorallocate($img, hexdec(substr($bg, 0, 2)), hexdec(substr($bg, 2, 2)), hexdec(substr($bg, 4, 2)));
            imagefill($img, 0, 0, $bgColor);
            $textColor = imagecolorallocate($img, 100, 100, 100);
            $text = substr($title, 0, 40);
            $x = max(10, (1200 - strlen($text) * 9) / 2);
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
