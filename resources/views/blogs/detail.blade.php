@extends('layouts.app')
@section('title','Blog')
@section('content')
<div class="container">
    <nav class="mt-3 me-3" aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-end">
            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{route('blogs.index')}}">Blogs</a></li>
            <li class="breadcrumb-item active" aria-current="page">Details</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-lg-4 order-2 order-lg-1">
            @include('blogs._sidebardetail')
        </div>

        <div class="col-lg-8 order-1 order-lg-2 pb-5">
            <!-- media -->
            <div class="wrapper-media">
                <img src="{{asset('assets/images/flower.jpg')}}" class="img-fluid w-100 h-100" alt="" srcset="">
            </div>
            <!-- post -->
            <div class="py-5">
                <h3>How to plant a rose?</h3>
                <p class="text-justify">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of "de Finibus Bonorum et Malorum" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, "Lorem ipsum dolor sit amet..", comes from a line in section 1.10.32.
                    The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from "de Finibus Bonorum et Malorum" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.
                </p>
                <div class="border-start border-5 border-success p-3 m-5">
                    "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum."
                </div>
                <p class="text-justify">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of "de Finibus Bonorum et Malorum" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, "Lorem ipsum dolor sit amet..", comes from a line in section 1.10.32.
                    The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from "de Finibus Bonorum et Malorum" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.
                </p>
                <div class="shadow-sm pt-5 pb-3">
                    <a href="{{url()->previous()}}" class="btn-previous text-decoration-none text-dark">
                        <span class="pe-2"><i class="fas fa-long-arrow-alt-left"></i></span>
                        Previous Page
                    </a>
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