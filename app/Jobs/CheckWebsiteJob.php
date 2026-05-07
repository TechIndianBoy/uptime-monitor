<?php

namespace App\Jobs;

use App\Models\Website;
use App\Services\WebsiteMonitorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckWebsiteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 15;

    public function __construct(
        public Website $website
    ) {}

    /**
     * Execute the job.
     */
    public function handle(WebsiteMonitorService $monitorService): void
    {
        $monitorService->check($this->website);
    }
}
