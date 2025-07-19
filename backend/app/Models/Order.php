<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'traveler_id',
        'package_type',
        'package_description',
        'weight_kg',
        'package_images',
        'pickup_location',
        'delivery_location',
        'shipping_date',
        'status',
    ];

    protected $casts = [
        'package_images' => 'array',
        'shipping_date' => 'date',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function traveler()
    {
        return $this->belongsTo(User::class, 'traveler_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
