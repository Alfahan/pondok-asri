<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'complaint_id',
        'user_id',
        'old_status',
        'new_status',
        'note',
    ];

    /**
     * Keluhan terkait log ini.
     */
    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    /**
     * User yang menulis log.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
