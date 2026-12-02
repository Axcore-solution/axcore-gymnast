<?php

namespace App\Models;

use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Instructor extends Model
{
    use BelongsToOrganization, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'pay_cents', 'pay_frequency', 'active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = ['organization_id', 'name', 'email', 'phone', 'pay_cents', 'pay_frequency', 'hired_on', 'active'];

    protected $casts = [
        'hired_on' => 'date',
        'active' => 'boolean',
    ];

    public function pay(): float
    {
        return $this->pay_cents / 100;
    }
}
