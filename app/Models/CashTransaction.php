<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fund_id',
        'category_id',
        'payment_id',
        'reversal_of_id',
        'type',
        'amount',
        'transaction_date',
        'description',
        'proof_path',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'integer',
        'transaction_date' => 'date',
    ];

    /**
     * Kas transaksi ini.
     */
    public function fund()
    {
        return $this->belongsTo(Fund::class);
    }

    /**
     * Kategori transaksi.
     */
    public function category()
    {
        return $this->belongsTo(CashCategory::class, 'category_id');
    }

    /**
     * Pembayaran sumber (jika iuran).
     */
    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * Transaksi asli yang dibalik (jika ini transaksi pembalik).
     */
    public function reversalOf()
    {
        return $this->belongsTo(CashTransaction::class, 'reversal_of_id');
    }

    /**
     * Transaksi pembalik dari transaksi ini.
     */
    public function reversedBy()
    {
        return $this->hasOne(CashTransaction::class, 'reversal_of_id');
    }

    /**
     * User yang menginput transaksi.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
