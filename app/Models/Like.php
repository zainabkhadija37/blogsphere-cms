<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Blog;

class Like extends Model
{
    use HasFactory;
     
    protected $table= "likes" ;

    protected $primaryKey = "id";

    protected $fillable = [
        'user_id',
        'blog_id'
    ];

    protected $hidden =[
    'updated_at',
    'deleted_at'
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
