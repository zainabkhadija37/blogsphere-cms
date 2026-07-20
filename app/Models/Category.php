<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Blog;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = "categories";

    protected $primarykey = "id";

    protected $fillable = [
        "name",
        "image",
        "slug",
        'popular',
        'status',
        "description"
    ];

    protected $nullable = [
        "created_at",
        "updated_at"
    ];
    public function blogs(){
        return $this->hasMany(Blog::class, "category_id","id");
    }
}
