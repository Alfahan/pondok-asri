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
        'status_huni',
    ];

    /**
     * Label unit, contoh: A-12.
     *
     * @var array<int, string>
     */
    protected $appends = ['label', 'nama_penghuni', 'no_hp'];

    /**
     * Akun yang terhubung ke unit ini.
     */
    public function user()
    {
        return $this->hasOne(User::class);
    }

    /**
     * Semua akun yang terhubung ke unit ini.
     */
    public function users()
    {
        return $this->hasMany(User::class);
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
     * Nama penghuni diambil dari akun yang terhubung ke unit.
     * (kompatibilitas untuk tampilan lama)
     */
    public function getNamaPenghuniAttribute(): ?string
    {
        if ($this->relationLoaded('users')) {
            return $this->users->first()->name ?? null;
        }

        return $this->relationLoaded('user') && $this->user ? $this->user->name : null;
    }

    /**
     * Nomor HP penghuni diambil dari akun yang terhubung ke unit.
     */
    public function getNoHpAttribute(): ?string
    {
        if ($this->relationLoaded('users')) {
            return $this->users->first()->no_hp ?? null;
        }

        return $this->relationLoaded('user') && $this->user ? $this->user->no_hp : null;
    }

    /**
     * Accessor label unit.
     */
    public function getLabelAttribute(): string
    {
        return $this->blok . '-' . $this->nomor;
    }
}
