<?php

namespace App\Models;

use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    use BelongsToOrganization;

    protected $fillable = ['organization_id', 'name', 'price_cents', 'duration_months', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function price(): float
    {
        return $this->price_cents / 100;
    }
}
