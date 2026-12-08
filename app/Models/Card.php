<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'user_id',
        'card_name',
        'card_number',
        'expiry',
        'cvv',
        'type',
        'status',
        'pin',
        'tap_to_pay',
        'atm_use',
        'online_shopping',
        'spending_limit'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
