<?php

namespace App\Jobs;

use App\Mail\WebsiteDownMail;
use App\Models\Alert;
use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendWebsiteDownAlertJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public Website $website
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $client = $this->website->client;

        Mail::to($client->email)
            ->send(new WebsiteDownMail($this->website));

        Alert::create([
            'website_id' => $this->website->id,
            'type' => 'down',
            'message' => "{$this->website->url} is down!",
            'sent_to' => $client->email,
            'sent_at' => now(),
            'is_resolved' => false,
            'is_active' => true,
        ]);
    }
}
