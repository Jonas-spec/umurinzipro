<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sender',
        'message',
    ];

    /**
     * Relation: A chat message belongs to a user (optional if user_id is nullable)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
