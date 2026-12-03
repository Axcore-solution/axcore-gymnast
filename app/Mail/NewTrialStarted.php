<?php

namespace App\Mail;

use Axcore\CoreSaas\Models\Organization;
use Illuminate\Mail\Mailable;

/** Internal heads-up to Axcore that a gym started a free trial. Always English. */
class NewTrialStarted extends Mailable
{
    public function __construct(public Organization $organization, public string $ownerName, public string $ownerEmail, public ?string $country)
    {
    }

    public function build(): static
    {
        return $this->locale('en_US')
            ->subject('New Gymnast trial started: '.$this->organization->name)
            ->view('mail.new-trial');
    }
}
