<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ticket_number',
        'unit_id',
        'user_id',
        'title',
        'description',
        'status',
        'closed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'closed_at' => 'datetime',
    ];

    /**
     * Unit pelapor.
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * User pelapor.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Lampiran keluhan.
     */
    public function attachments()
    {
        return $this->hasMany(ComplaintAttachment::class);
    }

    /**
     * Riwayat status keluhan.
     */
    public function logs()
    {
        return $this->hasMany(ComplaintLog::class);
    }
}
