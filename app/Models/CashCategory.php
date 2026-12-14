<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashCategory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fund_id',
        'name',
    ];

    /**
     * Kas pemilik kategori ini.
     */
    public function fund()
    {
        return $this->belongsTo(Fund::class);
    }

    /**
     * Transaksi pada kategori ini.
     */
    public function cashTransactions()
    {
        return $this->hasMany(CashTransaction::class, 'category_id');
    }
}
