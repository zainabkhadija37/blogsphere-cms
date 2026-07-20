<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Blog;
use App\Models\User;
use App\Models\Reply;
use Illuminate\Database\Eloquent\SoftDeletes;


class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'comments';

    protected $primarykey = 'id';

    protected $fillable =[

        'comments',
        'blogs_id',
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
        return $this->hasMany(Reply::class, 'comments_id', 'id');
    }
    public function blog()
    {
        return $this->belongsTo(Blog::class, 'blogs_id', 'id');
    }
   
}


