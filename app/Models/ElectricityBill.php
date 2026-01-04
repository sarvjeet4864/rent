<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\HasFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class ElectricityBill extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'previous_reading',
        'unit_rate',
        'amount',
        'month',
        'paid',
    ];

    //Many RentPayment records belong to one Room.

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    //$previous → previous meter reading.
    //$current → current meter reading.
    //$unit_rate → cost per unit.

    public static function calculationAmount($pervious, $current, $unit_rate){

    $unit = $current - $pervious; //Used Unit
    return $unti * $unit_rate; // Total Amount
}
}
