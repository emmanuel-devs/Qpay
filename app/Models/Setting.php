<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'contact_email',
        'contact_phone',
        'logo',
        'favicon',
        'maintenance_mode',
        'system_mode',
    ];
}
