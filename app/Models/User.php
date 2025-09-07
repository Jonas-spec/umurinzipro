<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
    'name',
    'username',
    'country_code',
    'phone',
    'email',
    'password',
    'role',
    'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var string[]
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get all enrollments for the user.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get all transactions for this client.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'client_id'); 
        // 'client_id' is the foreign key in the transactions table
    }
    // app/Models/User.php
    public function mediator()
    {
        return $this->hasOne(Mediator::class);
    }
     
    public function devices()
{
    return $this->hasMany(Device::class, 'client_id'); // assumes Device has client_id column
}

}
