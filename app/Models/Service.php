<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    // Fillable fields for mass assignment
    protected $fillable = [
        'name',
        'description',
        'price',
        'duration',
        'available_time',
        'is_active',
        'category',
        'created_by',
    ];

    // Optional: define relationship to the user who created the service
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
