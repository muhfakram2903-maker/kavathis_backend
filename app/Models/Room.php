<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'hotel_id', 'name', 'slug', 'type', 'description', 'price_per_night', 'capacity_adults', 'capacity_children', 'total_rooms', 'is_active'
    ];

    protected $casts = ['price_per_night' => 'decimal:2', 'is_active' => 'boolean'];

    public function hotel() { return $this->belongsTo(Hotel::class); }
    public function images() { return $this->hasMany(RoomImage::class); }
    public function facilities() { return $this->belongsToMany(RoomFacility::class, 'room_facility_mapping', 'room_id', 'facility_id'); }
}