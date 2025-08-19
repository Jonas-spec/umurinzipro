<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Update extends Model
{
    use HasFactory;

    // The table name (optional if it follows Laravel naming conventions)
    protected $table = 'updates';

    // The attributes that are mass assignable
    protected $fillable = [
        'event_name',
        'date',
        'location',
        'image',
        'description',
    ];

    // If you want to cast 'date' to a Carbon instance automatically
    protected $dates = [
        'date',
    ];
}
