<?php

namespace App\Console\Commands;

use App\Models\Domain;
use App\Services\DomainChecker;
use Illuminate\Console\Command;
use Throwable;

class CheckDomainsCommand extends Command
{
    protected $signature = 'domains:check {--domain= : Check one domain id immediately}';

    protected $description = 'Run scheduled availability checks for monitored domains.';

    public function handle(DomainChecker $checker): int
    {
        $query = Domain::query()
            ->with('user')
            ->where('is_active', true);

        if ($domainId = $this->option('domain')) {
            $query->whereKey($domainId);
        } else {
            $query->where(function ($query): void {
                $query->whereNull('next_check_at')
                    ->orWhere('next_check_at', '<=', now());
            });
        }

        $checked = 0;

        $query->chunkById(100, function ($domains) use ($checker, &$checked): void {
            foreach ($domains as $domain) {
                try {
                    $check = $checker->check($domain);
                    $checked++;

                    $this->line(sprintf(
                        '#%d %s %s %s %dms',
                        $domain->id,
                        $domain->url,
                        $check->is_available ? 'UP' : 'DOWN',
                        $check->status_code ?? '-',
                        $check->response_time_ms,
                    ));
                } catch (Throwable $exception) {
                    report($exception);
                    $this->error(sprintf('#%d %s failed: %s', $domain->id, $domain->url, $exception->getMessage()));
                }
            }
        });

        $this->info("Checked {$checked} domain(s).");

        return self::SUCCESS;
    }
}
