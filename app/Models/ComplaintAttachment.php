<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintAttachment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'complaint_id',
        'file_path',
    ];

    /**
     * Keluhan pemilik lampiran.
     */
    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }
}
