<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'unit_id',
        'fund_id',
        'total',
        'method',
        'proof_path',
        'status',
        'verified_by',
        'paid_at',
        'verified_at',
        'rejection_note',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total' => 'integer',
        'paid_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    /**
     * Unit pembayar.
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Kas penerima.
     */
    public function fund()
    {
        return $this->belongsTo(Fund::class);
    }

    /**
     * Bendahara yang memverifikasi.
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Rincian invoice yang dibayar.
     */
    public function items()
    {
        return $this->hasMany(PaymentItem::class);
    }

    /**
     * Transaksi kas yang terbentuk dari pembayaran ini.
     */
    public function cashTransactions()
    {
        return $this->hasMany(CashTransaction::class);
    }
}
