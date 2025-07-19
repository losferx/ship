<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'traveler_id',
        'departure_country',
        'arrival_country',
        'arrival_date',
        'available_weight_kg',
        'ticket_path',
    ];

    protected $casts = [
        'arrival_date' => 'date',
    ];

    public function traveler()
    {
        return $this->belongsTo(User::class, 'traveler_id');
    }
}
