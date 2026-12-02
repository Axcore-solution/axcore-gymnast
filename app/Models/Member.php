<?php

namespace App\Models;

use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Member extends Model
{
    use BelongsToOrganization, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'package_id', 'status', 'next_due_on', 'package_ends_on'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = [
        'organization_id', 'package_id', 'name', 'email', 'phone',
        'joined_on', 'package_starts_on', 'package_ends_on', 'next_due_on',
        'status', 'waiver_signed_at', 'waiver_signature_path',
    ];

    protected $casts = [
        'joined_on' => 'date',
        'package_starts_on' => 'date',
        'package_ends_on' => 'date',
        'next_due_on' => 'date',
        'waiver_signed_at' => 'datetime',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function isDefaulter(): bool
    {
        return $this->status === 'active' && $this->next_due_on?->isPast();
    }

    public function isExpiringSoon(int $days = 7): bool
    {
        return $this->status === 'active'
            && $this->package_ends_on
            && $this->package_ends_on->between(now(), now()->addDays($days));
    }
}
