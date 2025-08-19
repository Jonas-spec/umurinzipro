<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    // Add all fillable fields you want to mass assign
    protected $fillable = [
        'plan_id',
        'user_id',
        'status',
        'started_at',
        'ends_at',
        'email', // keep the old 'email' if needed
    ];

    // Relationship to User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship to Plan
    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }
}
