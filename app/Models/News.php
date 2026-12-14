<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
        'cover_path',
        'status',
        'allow_comments',
        'published_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'allow_comments' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Penulis berita.
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Komentar pada berita ini.
     */
    public function comments()
    {
        return $this->hasMany(NewsComment::class)->whereNull('parent_id');
    }

    /**
     * Semua komentar (termasuk balasan).
     */
    public function allComments()
    {
        return $this->hasMany(NewsComment::class);
    }

    /**
     * Membuat slug unik dari judul.
     */
    public static function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
