<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ImageBlog;
use App\Models\Media;
use App\Models\Like;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "blogs";

    protected $primarykey = "id";

    protected $fillable = [
        "title",
        'slug',
        'media_type',
        "content",
        'popular',
        'status',
        "category_id",
        'youtube_link',
        'meta_title',
        'meta_keyword',
        'meta_description'
    ];

    protected $nullable = [
        "created_at",
        "updated_at"
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, "category_id", "id");
    }
    public function comments()
    {
        return $this->hasMany(Comment::class, "blogs_id", "id");
    }
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function isLikedByUser()
    {
        $user = auth()->user();

        if ($user) {
            return $this->likes()->where('user_id', $user->id)->exists();
        }
        return false;
    }
    public function likesCount(): int
    {
        return $this->likes()->count();
    }
    public function media()
    {
        return $this->hasMany(Media::class);
    }
}
