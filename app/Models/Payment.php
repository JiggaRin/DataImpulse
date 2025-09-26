<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'subuser_id',
        'amount',
        'transaction_id',
        'status',
    ];

    public function subuser(): BelongsTo
    {
        return $this->belongsTo(Subuser::class);
    }
}
