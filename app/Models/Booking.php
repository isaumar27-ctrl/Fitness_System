<?php

namespace App\Models;
use App\Models\User;
use App\Models\Workout;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'user_id',
    'workout_id',
    'booking_date',
    'status',
];
public function user()
{
    return $this->belongsTo(User::class);
}
public function workout()
{
    return $this->belongsTo(Workout::class);
}
}
