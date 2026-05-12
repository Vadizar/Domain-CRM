<?php

namespace App\Services;

use App\Models\Domain;
use App\Models\DomainCheck;
use App\Notifications\DomainDownNotification;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Throwable;

class DomainChecker
{
    public function check(Domain $domain): DomainCheck
    {
        $startedAt = microtime(true);
        $checkedAt = now();
        $statusCode = null;
        $error = null;

        try {
            $response = Http::timeout($domain->timeout_seconds)
                ->connectTimeout($domain->timeout_seconds)
                ->withOptions(['allow_redirects' => true])
                ->send($domain->check_method, $domain->url);

            $statusCode = $response->status();
            $isAvailable = $response->successful() || $response->redirect();
        } catch (ConnectionException $exception) {
            $isAvailable = false;
            $error = $exception->getMessage();
        } catch (Throwable $exception) {
            $isAvailable = false;
            $error = $exception->getMessage();
        }

        $responseTimeMs = (int) round((microtime(true) - $startedAt) * 1000);
        $previousAvailability = $domain->last_is_available;

        $check = $domain->checks()->create([
            'checked_at' => $checkedAt,
            'is_available' => $isAvailable,
            'status_code' => $statusCode,
            'response_time_ms' => $responseTimeMs,
            'error' => $error,
        ]);

        $domain->forceFill([
            'last_checked_at' => $checkedAt,
            'last_is_available' => $isAvailable,
            'last_status_code' => $statusCode,
            'last_response_time_ms' => $responseTimeMs,
            'last_error' => $error,
            'next_check_at' => $checkedAt->copy()->addMinutes($domain->check_interval_minutes),
        ])->save();

        if ($domain->notify_on_failure && ! $isAvailable && $previousAvailability !== false) {
            $domain->refresh();
            $domain->user->notify(new DomainDownNotification($domain, $check));
        }

        return $check;
    }
}
