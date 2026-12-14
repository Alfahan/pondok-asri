<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DuesType extends Model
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
        'default_amount',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'default_amount' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Kas pemilik jenis iuran ini.
     */
    public function fund()
    {
        return $this->belongsTo(Fund::class);
    }

    /**
     * Invoice yang dihasilkan dari jenis iuran ini.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
