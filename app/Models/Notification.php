<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'is_read'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function send($user_id, $title, $message, $type = 'info')
    {
        return self::create([
            'user_id' => $user_id,
            'title' => $title,
            'message' => $message,
            'type' => $type
        ]);
    }
}
