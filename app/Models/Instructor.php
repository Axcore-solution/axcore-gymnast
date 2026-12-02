<?php

namespace App\Models;

use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    use BelongsToOrganization;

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
