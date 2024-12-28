<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\BlogMedia;
use App\Models\Collection;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('status', '1')->paginate(5);
        return $this->bindView($blogs);
    }

    public function show(Collection $collection)
    {
        $blogs = $collection->blogs()->paginate(5);
        $breadcurm = $collection->name;
        return $this->bindView($blogs,$breadcurm);
    }

    public function showVideoBlog(){
        $blogs = BlogMedia::getVideoBlogs()->paginate(5);
        $breadcurm = 'video';

        return $this->bindView($blogs,$breadcurm);
    }

    public function detail($id)
    {
        $blog = Blog::find($id);
        return view("blogs.detail", compact('blog'));
    }

    private function bindView($blogs,$breadcurm = 'all')
    {
        $collections = Collection::where('status', 1)->get();
        $recentposts = Blog::where('status',1)->inRandomOrder()->take(5)->get();
        return view("blogs.index", compact('breadcurm','blogs', 'collections', 'recentposts'));
    }
}
