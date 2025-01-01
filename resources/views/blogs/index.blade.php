@extends('layouts.app')

@section('title','Blog')

@section('content')
<div class="container-lg mb-5">
    <nav class="py-3 mt-3 me-3" aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-end">
            <li class="breadcrumb-item"><a href='{{route("$lang.home")}}'>Home</a></li>
            <li class="breadcrumb-item"><a href='{{route("$lang.blogs.index")}}'>Blogs</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{$breadcurm}}</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-lg-9 blog-list">

            @foreach($blogs as $blog)
            @include('includes.cards._blog')
            @endforeach

            <div class="nav d-flex justify-content-center my-b">
                {{$blogs->links()}}
            </div>

        </div>

        <div class="col-lg-3">
            @include('blogs._sidebar')
        </div>
    </div>
</div>
@endsection