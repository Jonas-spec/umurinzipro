<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
    'user_id','brand','model','serial_number','type','os','status',
    'imei_1','imei_2','imei_3_or_mac_or_plate','purchase_date','warranty_expiry',
    'location','notes','assigned_technician_id'
];

    // Each device belongs to a client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Each device may be assigned to a technician
    public function technician()
    {
        return $this->belongsTo(Technician::class, 'assigned_technician_id');
    }
    public function repairs() {
    return $this->hasMany(Repair::class);
    }
    public function assignedTechnician()
    {
        return $this->belongsTo(User::class, 'assigned_technician_id');
    }

}
