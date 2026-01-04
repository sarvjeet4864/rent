<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\HasFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Room extends Model
{
    

    protected $fillable = [
        'room_number',
        'rent',
        'meter_number',
        'is_occupied',
    ];
    protected $casts = [
        'rent' => 'decimal:2',
        // 'is_occupied' => 'boolen',
    ];

    //Means one Room has one Tenant.

    public function tenant()
    {
    return $this->hasOne(Tenant::class);
    }

    //Means one Room can have many pieces of Furniture.

    public function furniture(){
        return $this->hasMany(Furniture::class);
    }

    //Means one Room can have many RentPayment records.

    public function rentPayments(){
        return $this->hasMany(RentPayment::class);
    }
}
