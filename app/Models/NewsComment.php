<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NewsComment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'news_id',
        'user_id',
        'parent_id',
        'body',
    ];

    /**
     * Berita tempat komentar ini.
     */
    public function news()
    {
        return $this->belongsTo(News::class);
    }

    /**
     * Penulis komentar.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Komentar induk (jika balasan).
     */
    public function parent()
    {
        return $this->belongsTo(NewsComment::class, 'parent_id');
    }

    /**
     * Balasan komentar ini.
     */
    public function replies()
    {
        return $this->hasMany(NewsComment::class, 'parent_id');
    }
}
