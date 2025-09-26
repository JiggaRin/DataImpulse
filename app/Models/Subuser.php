<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subuser extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'api_subuser_id',
        'label',
        'balance',
        'threads',
        'sticky_start',
        'sticky_end',
        'default_pool_parameters',
        'blocked_hosts',
        'supported_protocols',
        'status',
    ];

    protected $casts = [
        'default_pool_parameters' => 'array',
        'blocked_hosts' => 'array',
        'supported_protocols' => 'array',
    ];

    public function payments(): Subuser|HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
