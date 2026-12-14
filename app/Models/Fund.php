<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fund extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'opening_balance',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'opening_balance' => 'integer',
    ];

    /**
     * Jenis iuran pada kas ini.
     */
    public function duesTypes()
    {
        return $this->hasMany(DuesType::class);
    }

    /**
     * Pembayaran yang masuk ke kas ini.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Kategori kas.
     */
    public function cashCategories()
    {
        return $this->hasMany(CashCategory::class);
    }

    /**
     * Transaksi kas.
     */
    public function cashTransactions()
    {
        return $this->hasMany(CashTransaction::class);
    }

    /**
     * Saldo kas: saldo awal + mutasi.
     */
    public function getBalanceAttribute(): int
    {
        $in = $this->cashTransactions()->where('type', 'in')->sum('amount');
        $out = $this->cashTransactions()->where('type', 'out')->sum('amount');

        return (int) $this->opening_balance + $in - $out;
    }
}
