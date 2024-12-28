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

    static function getVideoBlogs()
    {
        // $blog_ids =  self::select('blog_id')
        //     ->groupBy('blog_id')
        //     ->where('media_type',0)
        //     ->inRandomOrder()
        //     ->get();

        // $blogs =  array_map(function ($id) {
        //     return Blog::find($id);
        // }, $blog_ids->toArray());

        // return $blogs->flatten();

        $blog_ids = self::select('blog_id')
        ->groupBy('blog_id')
        ->where('media_type','>',0)
        ->inRandomOrder()
        ->pluck('blog_id');
        return Blog::whereIn('id',$blog_ids);
    }
}
