<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['customer_id', 'plot_id', 'booking_amount', 'booking_date', 'total_price'];

    public function installments()
    {
        return $this->hasMany(Installment::class);
    }

    public function getBalanceAttribute(): float
    {
        return (float) $this->total_price - (float) $this->booking_amount - (float) $this->installments()->sum('amount');
    }
}
