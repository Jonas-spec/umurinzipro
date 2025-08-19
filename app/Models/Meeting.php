<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'time',
        'link',
        'description',
        'status',
        'roles',
    ];

    // Automatically cast 'roles' to array when retrieved
    protected $casts = [
        'roles' => 'array', // store selected roles as JSON
    ];
}
