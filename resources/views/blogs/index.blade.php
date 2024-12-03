@extends('layouts.app')

@section('title','Blog')

@section('content')
<div class="container-lg mb-5">
    <div class="row">
        <div class="col-lg-8 blog-list">

            <div class="row card-blog shadow-sm pb-3 mx-0 my-5">
                <div class="col-md-4 wrapper-img p-0">
                    <video src="assets/video/tomato.webm" class="w-100 h-100" controls loop autoplay></video>
                </div>
                <div class="col-md-8 card-body">
                    <a href="{{route('blogs.detail',['id' => 1])}}" class="card-title text-decoration-none text-dark fw-bolder fs-5">How to plant roses?</a>
                    <small class="card-subtitle d-block"><i>by Author / 20 sep 2024</i></small>
                    <p>
                        Some quick example text to build on the card title and make up the bulk of the card's content.
                        Some quick example text to build on the card title and make up the bulk of the card's content. Some quick example text to build on the card title and make up the bulk of the card's content.
                        Some quick example text to build on the card title and make up the bulk of the card's content. Some quick example text to build on the card title and make up the bulk of the card's content.
                        Some quick example text to build on the card title and make up the bulk of the card's content. Some quick example text to build on the card title and make up the bulk of the card's content.
                        Some quick example text to build on the card title and make up the bulk of the card's content.
                    </p>
                    <a href="{{route('blogs.detail',['id' => 2])}}" class="btn btn-dark rouded">Read More</a>
                </div>
            </div>

           @include('includes._card_blog')

            <div class="nav d-flex justify-content-center mb-5">
                <ul class="pagination my-3">
                    <li class="page-item disabled">
                        <a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="javascript:void(0)">1</a></li>
                    <li class="page-item"><a class="page-link" href="javascript:void(0)">2</a></li>
                    <li class="page-item"><a class="page-link" href="javascript:void(0)">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0)">Next</a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="col-lg-4">
            @include('includes._sidebar_blog')
        </div>
    </div>
</div>
@endsection