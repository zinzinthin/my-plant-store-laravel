@extends('layouts.app')
@section('title','Blog')
@section('content')
<div class="container">
    <nav class="py-3 mt-3 me-3" aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-end">
            <li class="breadcrumb-item"><a href='{{route("$lang.home")}}'>Home</a></li>
            <li class="breadcrumb-item"><a href='{{route("$lang.blogs.index")}}'>Blogs</a></li>
            <li class="breadcrumb-item active" aria-current="page">Details</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-lg-3 order-2 order-lg-1">
            @include('blogs._sidebardetail')
        </div>

        <div class="col-lg-9 order-1 order-lg-2 ps-lg-5 pb-5">
            <!-- media -->
            <div class="wrapper-media">
                @switch($blog->medias->first()->media_type)
                @case(0)
                <img src="{{asset($blog->medias->first()->media_url) ?? asset('assets/images/icons/loading.gif')}}" class="card-img-top border h-100" alt="blog image">
                @break
                @case(1)
                <video src="{{asset($blog->medias->first()->media_url) ?? asset('assets/images/icons/loading.gif')}}" class="border bg-secondary w-100 h-100" controls loop autoplay></video>
                @break
                @default
                <div class="ratio ratio-16x9 w-100 h-100">
                    <iframe src="{{asset($blog->medias->first()->media_url) ?? asset('assets/images/icons/loading.gif')}}" class="w-100 h-100" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                @endswitch
            </div>
            <!-- post -->
            <div class="py-5">

                <h3>{{$blog->title}}</h3>

                <p class="text-justify my-3">{{$blog->description}}</p>

                <p class="text-justify">{{$blog->detail ?? ''}}</p>
                
                <div class="m-5">

                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 justify-content-between g-3">
                        @foreach($blog->getImages() as $image)
                        <div class="col" style="height: 300px;">
                            <img src="{{asset($image->media_url) ?? asset('assets/images/icons/loading.gif')}}" class="img-fluid w-100 h-100" alt="">
                        </div>
                        @endforeach
                    </div>

                </div>

                <p class="text-justify">{{$blog->detail ?? ''}}</p>


                <div class="border-start border-5 border-success p-3 m-5">
                    {{$blog->description}}
                </div>

                <div class="shadow-sm p-5">
                    <!-- <a href="{{url()->previous()}}" class="btn-previous text-decoration-none text-dark">
                        <span class="pe-2"><i class="fas fa-long-arrow-alt-left"></i></span>
                        Previous Page
                    </a> -->
                    <div class="float-end">
                        Share this post :
                        <span class="ps-2"><i class="fab fa-facebook fa-lg"></i></span>
                        <span class="ps-2"><i class="fab fa-telegram fa-lg"></i></span>
                    </div>
                </div>

            </div>
            <!-- comment -->
            <div class="">
                <h4 class="">2 comments</h4>

                <div class="d-flex my-4">
                    <div>
                        <img src="{{asset('assets/images/flower.webp')}}"
                            class="border border-success rounded-circle"
                            alt="profile" srcset="" width="60px" height="60px" />
                    </div>

                    <div class="px-3">
                        <h6>Kyaw Kyaw</h6>
                        <p class="border rounded-3 p-3 my-3">
                            The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested.
                            The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested.
                            The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested.
                        </p>
                        <div class="px-3">
                            <small>1 hr ago</small>
                            <span class="mx-3">
                                <i class="fas fa-thumbs-up fa-lg"></i>
                                <span class="">5</span>
                            </span>
                            <span class="">
                                <i class="fas fa-thumbs-down fa-lg"></i>
                                <span class="">2</span>
                            </span>
                        </div>
                    </div>


                </div>

                <div class="d-flex my-4">
                    <div>
                        <img src="{{asset('assets/images/rice.jpg')}}"
                            class="border border-success rounded-circle"
                            alt="profile" srcset="" width="60px" height="60px" />
                    </div>

                    <div class="px-3">
                        <h6>Su Su</h6>
                        <p class="border rounded-3 p-3 my-3">
                            The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested.
                        </p>
                        <div class="px-3">
                            <small>1 day ago</small>
                            <span class="mx-3">
                                <span class="text-success"><i class="fas fa-thumbs-up fa-lg"></i></span> 9
                            </span>
                            <span class="">
                                <i class="fas fa-thumbs-down fa-lg"></i>
                                <span class="">0</span>
                            </span>
                        </div>
                    </div>
                </div>
                <form class="py-3" action="">
                    <h4>Leave a comment</h4>
                    <div class="input-group my-3">
                        <input type="text" class="form-control border-end-0 rounded-3 p-3" placeholder="Comment..." aria-label="Recipient's username with two button addons">
                        <button type="button" class="btn border border-start-0 rounded-3 px-4"><img src="{{asset('assets/images/icons/send.svg')}}" width="18px" height="18px" alt="" srcset=""></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection