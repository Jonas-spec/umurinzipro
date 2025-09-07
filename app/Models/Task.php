<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'agent_id',
        'employee_id',
        'title',
        'description',
        'due_date',
        'status',
        'focus_time',
        'completed_at',
    ];

    // If you have relationships
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id'); // assuming agents are users
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id'); // assuming employees are users
    }
}
