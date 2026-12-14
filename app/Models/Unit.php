<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'blok',
        'nomor',
        'nama_penghuni',
        'no_hp',
        'status_huni',
    ];

    /**
     * Label unit, contoh: A-12.
     *
     * @var array<int, string>
     */
    protected $appends = ['label'];

    /**
     * Akun yang terhubung ke unit ini.
     */
    public function user()
    {
        return $this->hasOne(User::class);
    }

    /**
     * Invoice milik unit ini.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Pembayaran dari unit ini.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Keluhan dari unit ini.
     */
    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    /**
     * Accessor label unit.
     */
    public function getLabelAttribute(): string
    {
        return $this->blok . '-' . $this->nomor;
    }
}
