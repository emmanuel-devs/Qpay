<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'duration_months',
        'interest_rate',
        'monthly_repayment',
        'paid_amount',
        'purpose',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
