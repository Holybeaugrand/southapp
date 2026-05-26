<?php

namespace App\Console\Commands;

use App\Models\MailLog;
use App\Services\Mail\MailService;
use Illuminate\Console\Command;

/**
 * php artisan mail:maintenance
 *
 * Scheduled tasks (add to routes/console.php or Kernel):
 *   Schedule::command('mail:maintenance')->hourly();
 */
class MailMaintenanceCommand extends Command
{
    protected $signature = 'mail:maintenance
        {--stale-minutes=60 : Mark queued entries older than N minutes as failed}
        {--prune-days=90    : Delete log entries older than N days}
        {--dry-run          : Report without making changes}';

    protected $description = 'Clean stale mail_logs entries and prune old records';

    public function handle(MailService $mailService): int
    {
        $staleMinutes = (int) $this->option('stale-minutes');
        $pruneDays    = (int) $this->option('prune-days');
        $dryRun       = (bool) $this->option('dry-run');

        // ── 1. Stale queued → failed ───────────────────────────────────────
        $staleCount = MailLog::where('status', MailLog::STATUS_QUEUED)
            ->where('created_at', '<', now()->subMinutes($staleMinutes))
            ->count();

        if ($staleCount > 0) {
            if (! $dryRun) {
                $mailService->cleanStaleQueued($staleMinutes);
            }
            $this->line("[mail:maintenance] {$staleCount} stale queued entries marked as failed." . ($dryRun ? ' (dry-run)' : ''));
        } else {
            $this->line('[mail:maintenance] No stale queued entries found.');
        }

        // ── 2. Prune old records ───────────────────────────────────────────
        $pruneCount = MailLog::where('created_at', '<', now()->subDays($pruneDays))->count();

        if ($pruneCount > 0) {
            if (! $dryRun) {
                MailLog::where('created_at', '<', now()->subDays($pruneDays))->delete();
            }
            $this->line("[mail:maintenance] {$pruneCount} log entries older than {$pruneDays} days pruned." . ($dryRun ? ' (dry-run)' : ''));
        } else {
            $this->line("[mail:maintenance] No old log entries to prune.");
        }

        // ── 3. Summary ────────────────────────────────────────────────────
        $stats = MailLog::stats();
        $this->line(sprintf(
            '[mail:maintenance] Stats — today: %d sent / %d failed | all-time: %d | rate: %s%%',
            $stats['today_sent'],
            $stats['today_failed'],
            $stats['all_time_total'],
            $stats['success_rate'] ?? '—',
        ));

        return self::SUCCESS;
    }
}
