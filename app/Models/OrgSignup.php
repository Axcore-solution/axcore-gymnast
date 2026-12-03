<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Gymnast-owned facts about a gym: how it was created, country/timezone, trial reminder markers. */
class OrgSignup extends Model
{
    protected $guarded = [];

    protected $casts = [
        'trial_reminder_3d_sent_at' => 'datetime',
        'trial_reminder_end_sent_at' => 'datetime',
    ];
}
