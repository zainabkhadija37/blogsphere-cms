<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeoContent extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'seo_contents';

    protected $primaryKey = 'id';

    protected $fillable = [
        'meta_title',
        'meta_keyword',
        'meta_description'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
