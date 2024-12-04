@extends('layouts.app')

@section('title','Loyal Growth')

@section('content')

@include('includes._banner')

<!-- start container - our services, plant collections, new arrivals -->
<div class="container-lg">

    <!-- our services -->
    <section class="row row-cols-1 row-cols-lg-3 our-service g-3 my-5">

        <div class="col d-flex align-items-center">
            <div class="px-3">
                <span class="light-green"><i class="fas fa-truck fa-3x"></i></span>
            </div>
            <div class="float-end">
                <h5 class="fw-bold">Free Delivery</h5>
                <p>Free shipping near Yangon for all orders over 1,000,000 Kyats.</p>
            </div>
        </div>

        <div class="col d-flex align-items-center">
            <div class="px-3">
                <span class="light-green">
                    <i class="fas fa-money-check-alt fa-3x"></i>
                </span>
            </div>
            <div class="float-end">
                <h5 class="fw-bold">Safe Payment</h5>
                <p>With our payment gateway, don’t worry about your information.</p>
            </div>
        </div>

        <div class="col d-flex align-items-center">
            <div class="px-3">
                <span class="light-green">
                    <i class="fas fa-clock fa-3x"></i>
                </span>
            </div>
            <div class="float-end ">
                <h5 class="fw-bold">24/7 Support</h5>
                <p>Our customer support is available 24/7, so you can reach us anytime, day or night.</p>
            </div>
        </div>


    </section>
    <!-- /our services -->

    <!--plant collections  -->
    <secton class="plant-collection my-5">
        
            <div class="card shadow me-3 me-lg-5">
                <div class="d-flex align-items-center w-100 h-100">
                    <div class="ps-3 w-50">
                        <p class="fs-5">Big Sale Products</p>
                        <h2 class="mb-5">Plants <br /> For Healths</h2>
                        <a href="{{route('products.collection',['collection_name' => 'healths']) }}" class="card-link dark-green">SHOP NOW</a>
                    </div>
                    <img src="assets/images/plant-indoor.webp" class="img-fluid rounded-end float-end w-50 h-100" alt="" srcset="">
                </div>
            </div>
       
            <div class="card shadow me-3 me-lg-5">
                <div class="d-flex align-items-center w-100 h-100">
                    <div class="ps-3 w-50">
                        <p class="fs-5">Top Products</p>
                        <h2 class="mb-5">Plants <br /> For Indoor</h2>
                        <a href="{{ route('products.collection',['collection_name' => 'indoor']) }}" class="card-link dark-green">SHOP NOW</a>
                    </div>
                    <img src="assets/images/flower.jpg" class="img-fluid rounded-end float-end w-50 h-100" alt="" srcset="">

                </div>
            </div>
        
            <div class="card shadow">
                <div class="d-flex align-items-center w-100 h-100">
                    <div class="ps-3 w-50">
                        <p class="fs-5">Top Products</p>
                        <h2 class="mb-5">Plants <br /> For Indoor</h2>
                        <a href="{{ route('products.collection',['collection_name' => 'indoor']) }}" class="card-link dark-green">SHOP NOW</a>
                    </div>
                    <img src="assets/images/flower.jpg" class="img-fluid rounded-end float-end w-50 h-100" alt="" srcset="">

                </div>
            </div>
       

    </secton>
    <!-- /plant collections -->

    <!-- new arrivals -->
    <section class="new-arrival my-5">
        <div class="section-header p-3">
            <h1>New Arrivals</h1>
            <span class="underline"></span>
        </div>
        <ul id="newArivalTab" class="nav ms-lg-3" role="tablist">
            <li class="nav-item mx-lg-3" role="presentation">
                <a class="nav-link active" id="flower-tab" data-bs-toggle="tab" href="#flower" role="tab" aria-controls="flower"
                    aria-selected="true">FLOWER</a>
            </li>
            <li class="nav-item mx-lg-3" role="presentation">
                <a class="nav-link" id="annual-tab" data-bs-toggle="tab" href="#annual" role="tab" aria-controls="annual"
                    aria-selected="false">ANNUAL</a>
            </li>
            <li class="nav-item mx-lg-3" role="presentation">
                <a class="nav-link" id="perennial-tab" data-bs-toggle="tab" href="#perennial" role="tab"
                    aria-controls="perennial" aria-selected="false">PERENNIAL</a>
            </li>
        </ul>

        <!-- Tab content -->
        <div id="newArivalTabContent" class="tab-content">

            <div class="tab-pane fade show active" id="flower" role="tabpanel" aria-labelledby="flower-tab">
                <div id="carouselFlower" class="carousel carousel-plant carousel-dark">
                    <div class="carousel-inner">

                        @for($i=1;$i<=10;$i++)
                            @include("includes._card_flower")
                            @endfor

                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselFlower" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselFlower" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                    </div>
                </div>

                <div class="tab-pane fade" id="annual" role="tabpanel" aria-labelledby="annual-tab">
                    <div id="carouselAnnual" class="carousel carousel-plant carousel-dark">
                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <a href="{{route('products.detail',['id' => $i])}}" class="link-shop-detail">
                                    <div class="card card-plant shadow-sm">
                                        <div class="position-relative">
                                            <div class="card-image">
                                                <img src="assets/images/eggplant.webp" class="card-img-top h-100" alt="">
                                            </div>

                                            <span class="position-absolute top-0 start-0 bg-dark text-white m-3 px-2 py-1">-20%</span>
                                            <div class="card-icon-bar bg-light text-dark text-center position-absolute bottom-0 start-0 py-2">
                                                <span class="btn border border-success px-2 py-1 mx-3" data-bs-toggle="tooltip" data-bs-placement="top" title="in stock">100</span>
                                                <a href="home.php" class="btn" data-bs-toggle="tooltip" data-bs-placement="top" title="add to wishlist"><i
                                                        class="far fa-heart fa-lg"></i></a>
                                                <a href="home.php" class="btn show-modal" data-bs-toggle="tooltip" data-bs-placement="top" title="quick view"><i
                                                        class="far fa-eye fa-lg"></i></i></a>

                                            </div>
                                        </div>
                                        <div class="card-body text-center">
                                            <p class="card-title">Eggplant</p>
                                            <span class="dark-green fw-bold"> 800 MMK </span>
                                            <small class="text-decoration-line-through text-muted fw-small fw-light px-2"> 1000 MMK </small>
                                        </div>
                                    </div>
                                </a>

                            </div>



                        </div>
                        <button class="carousel-control-prev custom-control-pre" type="button" data-bs-target="#carouselAnnual"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next custom-control-next" type="button" data-bs-target="#carouselAnnual"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>

                <div class="tab-pane fade" id="perennial" role="tabpanel" aria-labelledby="perennial-tab">
                    <div id="carouselPerennial" class="carousel carousel-plant carousel-dark">
                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <a href="{{route('products.detail',['id' => $i])}}" class="link-shop-detail">
                                    <div class="card card-plant shadow-sm">
                                        <div class="position-relative">
                                            <div class="card-image">
                                                <img src="assets/images/mango.webp" class="card-img-top h-100" alt="">
                                            </div>

                                            <span class="position-absolute top-0 start-0 bg-light-green text-white m-3 px-2 py-1 d-none">sold
                                                out</span>
                                            <div class="card-icon-bar bg-light text-dark text-center position-absolute bottom-0 start-0 py-2">
                                                <span class="btn border border-success px-2 py-1 mx-3" data-bs-toggle="tooltip" data-bs-placement="top" title="in stock">100</span>

                                                <a href="home.php" class="btn" data-bs-toggle="tooltip" data-bs-placement="top" title="add to wishlist"><i
                                                        class="far fa-heart fa-lg"></i></a>
                                                <a href="home.php" class="btn show-modal" data-bs-toggle="tooltip" data-bs-placement="top" title="quick view"><i
                                                        class="far fa-eye fa-lg"></i></i></a>

                                            </div>
                                        </div>
                                        <div class="card-body text-center">
                                            <p class="card-title">Mango</p>
                                            <span class="dark-green fw-bold">$ 99.9 </span>
                                            <small class="text-decoration-line-through text-muted fw-small fw-light px-2 d-none">$50.0</small>
                                        </div>
                                    </div>
                                </a>

                            </div>



                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselPerennial" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselPerennial" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
    </section>
    <!-- /new arrivals -->
</div>
<!-- end container - our services, plant collections, new arrivals -->

<!-- start container fluid - today deals, preorder, latest blog -->
<div class="container-fluid">

    <!-- today deals -->
    <section class="today-deal my-5">
        <div class="section-header">
            <h1>Today Deals</h1>
            <span class="underline"></span>
        </div>
        <div id="carouselToday" class="carousel carousel-plant carousel-dark">
            <div class="carousel-inner">
                @for($i=1;$i<=10;$i++)
                    @include('includes._card_today_deal')
                    @endfor
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselToday" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselToday" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
            </div>
    </section>
    <!-- /today deals -->

    <!-- pre order -->
    <section class="pre-order my-5">
        <div class="section-header">
            <h1>Pre-Order Now</h1>
            <span class="underline"></span>
        </div>

        <div id="carouselPreOrder" class="carousel carousel-plant carousel-dark">
            <div class="carousel-inner">

                @for($i=1;$i<=5;$i++)
                    @include('includes._card_preorder')
                    @endfor

                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselPreOrder" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselPreOrder" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
            </div>
    </section>

    <!-- latest blog  -->
    <section class="mt-5" style="background-color: #eaf0e1;">
        <div class="container-lg py-5">

            <div class="section-header ">
                <h1>Our Latest Posts</h1>
                <span class="underline"></span>
            </div>

            <div id="carouselLatestBlog" class="carousel carousel-blog carousel-dark">
                <div class="carousel-inner">

                    @for($i=1;$i<=5;$i++)
                        @include('includes._card_latest_blog')
                        @endfor

                        </div>
                        <button class="carousel-control-prev custom-control-pre" type="button" data-bs-target="#carouselLatestBlog"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next custom-control-next" type="button" data-bs-target="#carouselLatestBlog"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                </div>
    </section>

</div>
<!-- end container fluid - today deals, preorder, latest blog -->

<!-- start modal section -->
@include('includes._modal_quickview')
<!-- end modal section -->

@endsection