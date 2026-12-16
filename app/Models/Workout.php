<?php

namespace App\Models;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    protected $fillable=[
     'user_id',
     'title',
     'description',
     'price',
     'image',
     'video',
     'video_url',
     
 ];
 public function user()
{
    return $this->belongsTo(User::class);
}
public function bookings()
{
    return $this->hasMany(Booking::class);
}
}

