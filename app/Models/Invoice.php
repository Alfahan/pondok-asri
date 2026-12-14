<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'unit_id',
        'dues_type_id',
        'period',
        'amount',
        'status',
        'note',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'period' => 'date',
        'amount' => 'integer',
    ];

    /**
     * Unit yang ditagih.
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Jenis iuran invoice ini.
     */
    public function duesType()
    {
        return $this->belongsTo(DuesType::class);
    }

    /**
     * User yang membuat invoice.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Rincian pembayaran yang membayar invoice ini.
     */
    public function paymentItems()
    {
        return $this->hasMany(PaymentItem::class);
    }

    /**
     * Total nominal yang sudah dibayar (dari item pembayaran yang verified).
     */
    public function getPaidAmountAttribute(): int
    {
        return (int) $this->paymentItems()
            ->whereHas('payment', fn ($query) => $query->where('status', 'verified'))
            ->sum('amount');
    }

    /**
     * Sisa tagihan.
     */
    public function getRemainingAmountAttribute(): int
    {
        return max(0, (int) $this->amount - $this->paid_amount);
    }
}
