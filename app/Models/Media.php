<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Blog;

class Media extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'media';

    protected $primaryKey = 'id';

    protected $fillable = [
        'blog_id',
        'media_type',
        'media',
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
        'deleted_at'
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
