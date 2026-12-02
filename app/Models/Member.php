<?php

namespace App\Models;

use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Support\Pdf;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Member extends Model
{
    use BelongsToOrganization, LogsActivity;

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

    protected static function booted(): void
    {
        // Every member gets a per-gym number (shown as e.g. GY-0042) and an unguessable token
        // that the QR code on their card points to.
        static::creating(function (Member $member) {
            $member->card_token ??= Str::random(24);
            $member->member_no ??= (int) DB::table('members')
                ->where('organization_id', $member->organization_id)
                ->lockForUpdate()
                ->max('member_no') + 1;
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'package_id', 'status', 'next_due_on', 'package_ends_on'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function payments(): MorphMany
    {
        return $this->morphMany(Transaction::class, 'reference');
    }

    public function code(): string
    {
        $words = preg_split('/[^\pL\pN]+/u', (string) $this->organization?->name, -1, PREG_SPLIT_NO_EMPTY) ?: ['GYM'];
        $prefix = count($words) > 1
            ? implode('', array_map(fn ($w) => mb_substr($w, 0, 1), array_slice($words, 0, 3)))
            : mb_substr($words[0], 0, 2);

        return mb_strtoupper($prefix).'-'.str_pad((string) ($this->member_no ?? $this->id), 4, '0', STR_PAD_LEFT);
    }

    public function isDefaulter(): bool
    {
        return $this->status === 'active' && $this->next_due_on && $this->next_due_on->lt(today());
    }

    public function isExpiringSoon(int $days = 7): bool
    {
        return $this->status === 'active'
            && $this->package_ends_on
            && $this->package_ends_on->between(today(), today()->addDays($days));
    }

    /** active | overdue | expiring | cancelled */
    public function uiStatus(): string
    {
        return match (true) {
            $this->status !== 'active' => 'cancelled',
            $this->isDefaulter() => 'overdue',
            $this->isExpiringSoon() => 'expiring',
            default => 'active',
        };
    }

    public function daysOverdue(): int
    {
        return $this->isDefaulter() ? (int) $this->next_due_on->diffInDays(today()) : 0;
    }

    /** Signatures live on the private disk (stored as "private/<path>") and are never web-accessible. */
    public function signatureFile(): ?string
    {
        $path = (string) $this->waiver_signature_path;

        if (! str_starts_with($path, 'private/')) {
            return null;
        }

        $relative = substr($path, strlen('private/'));

        return Storage::disk('local')->exists($relative) ? Storage::disk('local')->path($relative) : null;
    }

    public function signatureDataUri(): ?string
    {
        return Pdf::dataUri($this->signatureFile());
    }
}
