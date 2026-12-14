<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'payment_id',
        'invoice_id',
        'amount',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'integer',
    ];

    /**
     * Pembayaran induk.
     */
    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * Invoice yang dibayar.
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
