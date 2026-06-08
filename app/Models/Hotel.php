<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hotel extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'description', 'address', 'city', 'province', 'zip_code', 'latitude', 'longitude', 'rating', 'is_active'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'rating' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function images() { return $this->hasMany(HotelImage::class); }
    public function rooms() { return $this->hasMany(Room::class); }
    public function facilities() { return $this->belongsToMany(HotelFacility::class, 'hotel_facility_mapping', 'hotel_id', 'facility_id'); }
    public function bookings() { return $this->hasMany(Booking::class); }
    public function reviews() { return $this->hasMany(Review::class); }
}