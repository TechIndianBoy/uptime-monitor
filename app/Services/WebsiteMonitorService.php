<?php

namespace App\Services;

use App\Jobs\SendWebsiteDownAlertJob;
use App\Models\Website;
use App\Models\WebsiteCheck;
use Illuminate\Support\Facades\Http;

class WebsiteMonitorService
{
    public function check(Website $website): void
    {
        $status = 'down';
        $responseCode = null;
        $responseTime = null;
        $errorMessage = null;

        try {

            // Start response timer
            $startTime = microtime(true);

            $response = Http::timeout(10)
                ->get($website->url);

            $responseTime = (microtime(true) - $startTime) * 1000;

            $responseCode = $response->status();

            if ($response->successful()) {
                $status = 'up';
            } else {
                $status = 'down';
            }

        } catch (\Exception $exception) {

            $status = 'down';

            $errorMessage = $exception->getMessage();
        }

        WebsiteCheck::create([
            'website_id' => $website->id,
            'status' => $status,
            'response_code' => $responseCode,
            'response_time_ms' => $responseTime ? (int) $responseTime : null,
            'error_message' => $errorMessage,
            'checked_at' => now(),
            'is_active' => true,
        ]);

        // Send alert only on UP -> DOWN transition
        if (
            $website->last_status === 'up' &&
            $status === 'down'
        ) {
            SendWebsiteDownAlertJob::dispatch($website);
        }

        $website->update([
            'last_status' => $status,
            'last_checked_at' => now(),
            'last_response_code' => $responseCode,
            'last_response_time_ms' => $responseTime ? (int) $responseTime : null,
            'last_error' => $errorMessage,
        ]);
    }
}
