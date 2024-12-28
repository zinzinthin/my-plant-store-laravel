<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use HasFactory;
    use SoftDeletes;

    function medias(){
        return $this->hasMany(BlogMedia::class);
    }

    function author(){
        return $this->belongsTo(Author::class);
    }

    function getImages(){
        return $this->medias()->where('media_type',0)->inRandomOrder()->take(4)->get();
    }

    function getMedia(){
       return ($this->medias->first()->media_type== 0 ) ? $this->medias->first()->media_url : 'assets/images/icons/video.png';
    }

    function getAuthorPosts($id){
        return Blog::where('author_id',$id)->inRandomOrder()->take(5)->get();
    }

    // function getDetails(){
    //    return explode("\n \n",$this->detail);
    // }

}
