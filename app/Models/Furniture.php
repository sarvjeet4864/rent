<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\HasFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Furniture extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'quantity',
        'room_id',
        
    ];

    public static function types()
    {
        return[
            'chair','table','cot', 'sofa', 'cupboard', 'other',
        ];
    }

    public function room()
    {
        return $this->belongsTo(Room::Class);
    }
}
