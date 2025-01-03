<div id="carouselBanner" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($banners as $banner)
        <div class="carousel-item @if($loop->first) active @endif">

            <div class="carousel-caption">
                <h1 class="text-nowrap fw-bolder my-4 my-lg-5" style="letter-spacing: .2rem;">{{$banner->title}}</h1>
                @if($banner->hasDiscount())
                <div>
                    <h4 class="my-4 my-lg-5">Discount <span class="dark-green fw-bold fs-5 me-2">{{$banner->discount->percentage ?? ''}}% Off</span></h4>
                    <h2 class="caption-date fst-italic my-3 m-lg-5">{{$banner->getDate($banner->discount->start_date) ?? ''}} <span style="-webkit-text-stroke: 1.5px blue;">to</span> {{$banner->getDate($banner->discount->end_date) ?? ''}}</h2>
                </div>
                @else
                <h4 class="my-4 my-lg-5">{{$banner->description}}</h4>
                @endif
                <div class="text-center">
                    <a href='{{$banner->hasDiscount() ? '#todayDeal' : route("$lang.products.index")}}' class="btn btn-dark text-white btn-discover my-4">SHOP NOW</a>
                </div>

            </div>

            <!-- arrow banner image -->
            <div class="wrapper-banner-img wrapper-banner-img  float-end d-none d-sm-block">
                <img src="{{asset($banner->cover)}}" class="img-fluid w-100 h-100"
                    alt="{{$banner->title}}" />
            </div>

        </div>
        @endforeach

    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanner" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselBanner" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>

</div>