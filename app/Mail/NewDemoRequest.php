<?php

namespace App\Mail;

use App\Models\DemoRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewDemoRequest extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public DemoRequest $demoRequest)
    {
    }

    public function build(): static
    {
        // Internal notification: always English, whatever language the visitor used.
        return $this->locale('en_US')
            ->subject('New Gymnast demo request: '.$this->demoRequest->gym_name)
            ->view('mail.demo-request');
    }
}
