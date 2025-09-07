<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'city',
        'country',
        'national_id',
        'gender',
        'date_of_birth',
        'notes',
        'user_id', // include user_id for foreign key
    ];

    // ===== Relationships =====

    /**
     * Products purchased by the client (many-to-many)
     */
    public function products()
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }

    /**
     * Orders made by the client (one-to-many)
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Payments made by the client (one-to-many)
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Bookings made by the client (one-to-many)
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * The user who manages or created this client (optional)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function devices() {
    return $this->hasMany(Device::class);
    }

    
}
