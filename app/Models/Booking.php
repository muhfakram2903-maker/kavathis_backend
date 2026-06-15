<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'hotel_id', 'promotion_id', 'booking_code', 'check_in_date', 'check_out_date', 'total_guests', 'guest_name', 'guest_phone', 'guest_address', 'original_price', 'discount_amount', 'final_price', 'status', 'special_request', 'expired_at'
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'original_price' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'final_price' => 'decimal:2',
        'expired_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function hotel() { return $this->belongsTo(Hotel::class); }
    public function promotion() { return $this->belongsTo(Promotion::class); }
    public function details() { return $this->hasMany(BookingDetail::class); }
    public function payment() { return $this->hasOne(Payment::class); }
    public function review() { return $this->hasOne(Review::class); }
}