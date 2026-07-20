<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reply extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'replies';

    protected $primaryKey = 'id';

    protected $fillable =[

        'comments_id',
        'reply',
        'users_id'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function users()
    {
        return $this ->belongsTo(User::class,"users_id", "id");
    }
    public function replies()
    {
        return $this->hasMany(Reply::class, 'parent_id', 'id');
    }
    public function comments()
    {
        return $this->belongsTo(Comment::class, 'comment_id');
    }
}
