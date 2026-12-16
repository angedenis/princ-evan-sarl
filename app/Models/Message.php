<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'message';

    protected $fillable = [
        'message_id', 'message_thread_code', 'message', 'sender', 'timestamp', 'read_status', 'objetmessage', 'resumemessage', 'piecejointe', 'nompiecejointe'
    ];

    protected $casts = [
        'message_id' => 'integer',
        'read_status' => 'integer',
        'piecejointe' => 'integer',
    ];

    public $timestamps = false;
}