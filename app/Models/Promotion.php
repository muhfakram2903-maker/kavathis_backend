<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promotion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'description', 'discount_type', 'discount_value', 'min_transaction_amount', 'max_usage', 'start_date', 'end_date', 'is_active'
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_transaction_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function bookings() { return $this->hasMany(Booking::class); }
}