@extends('layouts.app')

@section('content')

@include('partials.banners._home')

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
            @foreach($types as $type)
            <li class="nav-item mx-lg-3" role="presentation">
                <a href="#{{$type->name}}" id="" class="nav-link text-uppercase @if($loop->first) active @endif" data-bs-toggle="tab" role="tab">{{$type->name}}</a>
            </li>
            @endforeach
        </ul>

        <!-- Tab content -->
        <div id="newArivalTabContent" class="tab-content">

            @foreach($types as $type)
            <div class="tab-pane fade @if($loop->first) show active @endif" id="{{$type->name}}" role="tabpanel">
                <div id="carousel{{$type->id}}" class="carousel carousel-plant carousel-dark">
                    <div class="carousel-inner">
                        
                     @php
                        $filterProducts = $products->where('product_type_id',$type->id)->chunk(2);
                     @endphp

                     @foreach($filterProducts as $chunk)
                     <div class="carousel-item @if($loop->first) active @endif)">
                         @foreach($chunk as $product)
                            @include('includes.cards._plant')
                         @endforeach
                     </div>
                     @endforeach

                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carousel{{$type->id}}" data-bs-slide="prev">
                        <span class="btn btn-lg btn-outline-info" aria-hidden="true"><i class="fa-solid fa-chevron-left fa-lg"></i></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carousel{{$type->id}}" data-bs-slide="next">
                        <span class="btn btn-lg btn-outline-info"><i class="fa-solid fa-chevron-right fa-lg"></i></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
            @endforeach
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
                    @include('includes.cards._today_deal')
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
                    @include('includes.cards._preorder')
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
                        @include('includes.cards._latest_blog')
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
    @include('includes.modals._quickview')
<!-- end modal section -->

@endsection