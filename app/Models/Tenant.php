<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\HasFactory;

class Tenant extends Model
{
    protected $fillable = [
        'room_id',
        'name',
        'phone',
        'address',
        'move_in_date',
    ];

    // Each Tenant is assigned to one Room ----  Room can have many Tenants ---- This creates a many-to-one relationship //
    public function room()
    {
        return $this->belongsTo(Room::class);
    } 


    // One Tenant can make multiple Rent Payments ----- Each Rent Payment belongs to one Tenant ----- This is a one-to-many relationship //

    public function rentPayments()
    {
        return $this->hasMany(RentPayment::class);
    }
}
