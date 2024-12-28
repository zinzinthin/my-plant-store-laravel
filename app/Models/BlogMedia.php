<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogMedia extends Model
{

    protected $table = 'blog_medias';

    use HasFactory;

    function blog()
    {
        $this->belongsTo(Blog::class);
    }

    static function getRecentBlogs()
    {
        $blog_ids =  self::select('blog_id')
            ->groupBy('blog_id')
            ->inRandomOrder()
            ->take(5)
            ->get();

        return array_map(function ($id) {
            return Blog::find($id);
        }, $blog_ids->toArray());
    }
}
