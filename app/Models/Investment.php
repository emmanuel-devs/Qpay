<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    protected $fillable = [
        'user_id',
        'asset_name',
        'quantity',
        'average_price'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
