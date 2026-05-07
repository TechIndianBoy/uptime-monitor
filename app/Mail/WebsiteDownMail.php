<?php

namespace App\Mail;

use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WebsiteDownMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Website $website
    ) {}

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->from('do-not-reply@example.com')
            ->subject("{$this->website->url} is down!")
            ->text('emails.website-down');
    }
}
