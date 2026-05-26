<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminDataController extends Controller
{
    /**
     * Entity groups available for export/import.
     * Each group has a label, icon, colour, and the list of DB tables it covers.
     */
    protected array $groups = [
        'content' => [
            'label'  => 'Content & Structure',
            'icon'   => 'bi-layers',
            'color'  => '#6366F1',
            'tables' => [
                'categories', 'subcategories', 'group_categories',
                'business_categories', 'cities', 'pages',
                'hero_slides', 'banners', 'announcements', 'badge_types',
            ],
        ],
        'businesses' => [
            'label'  => 'Businesses',
            'icon'   => 'bi-building',
            'color'  => '#059669',
            'tables' => ['businesses', 'business_badges'],
        ],
        'listings' => [
            'label'  => 'Listings & Marketplace',
            'icon'   => 'bi-tag',
            'color'  => '#F59E0B',
            'tables' => ['listings', 'listing_images', 'inquiries', 'favorites', 'reports', 'saved_searches'],
        ],
        'groups' => [
            'label'  => 'Groups',
            'icon'   => 'bi-people',
            'color'  => '#8B5CF6',
            'tables' => ['groups'],
        ],
        'users' => [
            'label'  => 'Users & Profiles',
            'icon'   => 'bi-person-circle',
            'color'  => '#0EA5E9',
            'tables' => [
                'users', 'seller_profiles', 'user_badges', 'user_pins',
                'notification_preferences', 'onboarding_answers', 'onboarding_sessions',
                'push_subscriptions', 'notifications', 'webauthn_credentials',
            ],
        ],
        'security' => [
            'label'  => 'Security & Activity',
            'icon'   => 'bi-shield-lock',
            'color'  => '#7C3AED',
            'tables' => [
                'otp_challenges', 'mail_logs',
            ],
        ],
        'settings' => [
            'label'  => 'App Settings',
            'icon'   => 'bi-sliders',
            'color'  => '#DC2626',
            'tables' => [
                'pwa_settings', 'donation_settings', 'signup_settings',
                'otp_settings', 'smtp_settings', 'theme_settings',
                'maintenance_settings', 'splash_configs', 'site_contents',
                'site_content_versions', 'onboarding_questions',
            ],
        ],
        'ads' => [
            'label'  => 'Advertising',
            'icon'   => 'bi-megaphone',
            'color'  => '#D97706',
            'tables' => [
                'ads', 'advertisers', 'ad_settings', 'ad_slots',
                'ad_placements', 'ad_slot_assignments', 'ad_assets',
            ],
        ],
    ];

    public function index()
    {
        $counts = $this->tableCounts();

        return view('admin.data.index', [
            'groups' => $this->groups,
            'counts' => $counts,
        ]);
    }

    /**
     * Stream a JSON export of the requested entity groups.
     */
    public function export(Request $request)
    {
        $request->validate([
            'groups' => ['required', 'array', 'min:1'],
            'groups.*' => ['required', 'string', 'in:' . implode(',', array_keys($this->groups))],
        ]);

        $selectedGroups = $request->input('groups');
        $payload = [
            '_meta' => [
                'version'     => '1.0',
                'app'         => config('app.name', 'SouthApp'),
                'exported_at' => now()->toIso8601String(),
                'groups'      => $selectedGroups,
                'counts'      => [],
            ],
        ];

        foreach ($selectedGroups as $groupKey) {
            $meta = $this->groups[$groupKey];
            foreach ($meta['tables'] as $table) {
                if (!Schema::hasTable($table)) {
                    continue;
                }
                $rows = DB::table($table)->get()->map(fn ($r) => (array) $r)->toArray();
                $payload[$table] = $rows;
                $payload['_meta']['counts'][$table] = count($rows);
            }
        }

        $filename = 'southapp_data_' . now()->format('Ymd_His') . '.json';
        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return response($json, 200, [
            'Content-Type'        => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Preview a JSON export file — returns group summary without writing any data.
     */
    public function preview(Request $request)
    {
        $request->validate([
            'json_file' => ['required', 'file', 'mimes:json,txt', 'max:131072'],
        ]);

        $payload = $this->parseUpload($request->file('json_file'));
        if ($payload === null) {
            return response()->json(['success' => false, 'error' => 'Invalid or unreadable JSON file.'], 422);
        }

        $meta    = $payload['_meta'] ?? [];
        $summary = [];
        foreach ($payload as $table => $rows) {
            if ($table === '_meta' || !is_array($rows)) continue;
            $summary[] = [
                'table'    => $table,
                'rows'     => count($rows),
                'group'    => $this->tableGroup($table),
                'exists_db'=> Schema::hasTable($table),
            ];
        }

        return response()->json([
            'success'    => true,
            'app'        => $meta['app'] ?? '?',
            'version'    => $meta['version'] ?? '?',
            'exported_at'=> $meta['exported_at'] ?? '?',
            'groups'     => $meta['groups'] ?? [],
            'summary'    => $summary,
            'total_rows' => array_sum(array_column($summary, 'rows')),
        ]);
    }

    /**
     * Import a JSON export file — truncates & reloads selected tables.
     */
    public function import(Request $request)
    {
        $request->validate([
            'json_file'    => ['required', 'file', 'mimes:json,txt', 'max:131072'],
            'tables'       => ['required', 'array', 'min:1'],
            'tables.*'     => ['required', 'string'],
            'mode'         => ['required', 'in:upsert,truncate'],
        ]);

        $payload = $this->parseUpload($request->file('json_file'));
        if ($payload === null) {
            return response()->json(['success' => false, 'error' => 'Invalid JSON file.'], 422);
        }

        $requestedTables = $request->input('tables');
        $mode            = $request->input('mode', 'upsert');
        $imported        = [];
        $skipped         = [];

        // Only import tables that exist in both the file and the schema
        $allowedTables = collect($this->groups)->flatMap(fn ($g) => $g['tables'])->unique()->toArray();

        DB::beginTransaction();
        try {
            foreach ($requestedTables as $table) {
                if (!isset($payload[$table])) {
                    $skipped[] = $table . ' (not in file)';
                    continue;
                }
                if (!Schema::hasTable($table)) {
                    $skipped[] = $table . ' (table missing in DB)';
                    continue;
                }
                if (!in_array($table, $allowedTables)) {
                    $skipped[] = $table . ' (not allowed)';
                    continue;
                }

                $rows = $payload[$table];
                if (!is_array($rows)) {
                    $skipped[] = $table . ' (bad format)';
                    continue;
                }

                DB::statement('SET FOREIGN_KEY_CHECKS=0');

                if ($mode === 'truncate') {
                    DB::table($table)->truncate();
                    foreach (array_chunk($rows, 200) as $chunk) {
                        DB::table($table)->insert($chunk);
                    }
                } else {
                    // Upsert — get primary key column
                    $pk = $this->primaryKey($table);
                    foreach (array_chunk($rows, 200) as $chunk) {
                        if ($pk && isset($chunk[0][$pk])) {
                            DB::table($table)->upsert($chunk, [$pk]);
                        } else {
                            foreach ($chunk as $row) {
                                DB::table($table)->insertOrIgnore($row);
                            }
                        }
                    }
                }

                DB::statement('SET FOREIGN_KEY_CHECKS=1');
                $imported[$table] = count($rows);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
            return response()->json([
                'success' => false,
                'error'   => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success'  => true,
            'imported' => $imported,
            'skipped'  => $skipped,
            'mode'     => $mode,
        ]);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    protected function tableCounts(): array
    {
        $counts = [];
        foreach ($this->groups as $meta) {
            foreach ($meta['tables'] as $table) {
                try {
                    $counts[$table] = DB::table($table)->count();
                } catch (\Throwable) {
                    $counts[$table] = 0;
                }
            }
        }
        return $counts;
    }

    protected function parseUpload(\Illuminate\Http\UploadedFile $file): ?array
    {
        try {
            $content = file_get_contents($file->getRealPath());
            $decoded = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
            return is_array($decoded) ? $decoded : null;
        } catch (\Throwable) {
            return null;
        }
    }

    protected function tableGroup(string $table): string
    {
        foreach ($this->groups as $key => $meta) {
            if (in_array($table, $meta['tables'])) {
                return $meta['label'];
            }
        }
        return 'Other';
    }

    protected function primaryKey(string $table): ?string
    {
        try {
            $cols = DB::select("SHOW KEYS FROM `{$table}` WHERE Key_name = 'PRIMARY'");
            return $cols[0]->Column_name ?? null;
        } catch (\Throwable) {
            return 'id';
        }
    }
}
