<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Savings extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'interest_rate',
        'duration_months',
        'status',
        'unlocks_at'
    ];

    protected $casts = [
        'unlocks_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
