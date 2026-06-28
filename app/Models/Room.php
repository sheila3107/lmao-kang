<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = ['id'];

    public function guest() {
        return $this->belongsTo(Guest::class); // Guests -> Bookings [cite: 15]
    }

    public function user() {
        return $this->belongsTo(User::class); // Users -> Bookings [cite: 15]
    }

    public function rooms() {
        return $this->belongsToMany(Room::class, 'booking_rooms')->withPivot('room_price'); // Many-to-Many [cite: 15]
    }

    public function services() {
        return $this->belongsToMany(HotelService::class, 'booking_services')->withPivot('qty', 'subtotal'); // Many-to-Many [cite: 15]
    }

    public function payment() {
        return $this->hasOne(Payment::class); // Bookings -> Payments [cite: 15]
    }

    public function checkIn() {
        return $this->hasOne(CheckIn::class); // One-to-One [cite: 15]
    }

    public function checkOut() {
        return $this->hasOne(CheckOut::class); // One-to-One [cite: 15]
    }
}
