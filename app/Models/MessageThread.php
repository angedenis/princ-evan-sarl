<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageThread extends Model
{
    protected $table = 'message_thread';

    protected $fillable = [
        'message_thread_id', 'message_thread_code', 'sender', 'reciever', 'last_message_timestamp'
    ];

    protected $casts = [
        'message_thread_id' => 'integer',
    ];

    public $timestamps = false;
}