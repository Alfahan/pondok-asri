<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ["unit_id", "name", "no_hp", "username", "password", "is_active"];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ["password", "remember_token"];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        "is_active" => "boolean",
    ];

    /**
     * Accessor tambahan untuk frontend.
     *
     * @var array<int, string>
     */
    protected $appends = ["role"];

    /**
     * Unit yang ditempati (null untuk pengurus).
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Invoice yang dibuat user ini.
     */
    public function invoicesCreated()
    {
        return $this->hasMany(Invoice::class, "created_by");
    }

    /**
     * Payment yang diverifikasi user ini.
     */
    public function paymentsVerified()
    {
        return $this->hasMany(Payment::class, "verified_by");
    }

    /**
     * Kas yang diinput user ini.
     */
    public function cashTransactions()
    {
        return $this->hasMany(CashTransaction::class, "created_by");
    }

    /**
     * Keluhan yang dibuat user ini.
     */
    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    /**
     * Log keluhan yang ditulis user ini.
     */
    public function complaintLogs()
    {
        return $this->hasMany(ComplaintLog::class);
    }

    /**
     * Berita yang ditulis user ini.
     */
    public function news()
    {
        return $this->hasMany(News::class);
    }

    /**
     * Komentar berita user ini.
     */
    public function newsComments()
    {
        return $this->hasMany(NewsComment::class);
    }

    /**
     * Nama role utama (untuk ditampilkan di frontend).
     * Hanya diambil dari relasi yang sudah di-load agar tidak menambah query.
     */
    public function getRoleAttribute(): ?string
    {
        if (!$this->relationLoaded("roles")) {
            return null;
        }

        $role = $this->roles->first();

        return $role ? $role->name : null;
    }

    /**
     * Peta permission user, contoh: ['units.view' => true].
     */
    public function getPermissionArray()
    {
        return $this->getAllPermissions()->mapWithKeys(function ($permission) {
            return [$permission["name"] => true];
        });
    }

    /**
     * Cek apakah user adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole("admin");
    }

    /**
     * Cek apakah user termasuk pengurus (bukan warga).
     */
    public function isPengurus(): bool
    {
        return $this->hasAnyRole(["admin", "bendahara_lingkungan", "bendahara_dkm"]);
    }
}
