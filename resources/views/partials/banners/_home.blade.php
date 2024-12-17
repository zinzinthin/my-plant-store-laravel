<div id="carouselBanner" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($banners as $banner)
        <div class="carousel-item @if($loop->first) active @endif">
            <div class="carousel-caption">
                <h1 class="fw-bolder">{{$banner->name}}</h1>
                <!-- <h4 class="my-4">{{$banner->description}}</h4> -->
                <h4 class="my-5">Discount <span class="dark-green fs-5 me-2">{{$banner->percentage}}% Off</span> >> <span class="text-info fst-italic fs-4">{{$banner->start_date}} -> {{$banner->end_date}}</span></h4>
                <a href="{{route('products.index')}}" class="btn btn-dark text-white btn-discover">SHOP NOW</a>
            </div>
            <div class="wrapper-banner-img wrapper-banner-img  float-end d-none d-sm-block">
                <img src="{{asset($banner->cover)}}" class="img-fluid w-100 h-100"
                    alt="{{$banner->name}}" />
            </div>

        </div>
        @endforeach
        <!-- <div class="carousel-item active">
            <div class="carousel-caption">
                <h1 class="fw-bolder">BEST SALE</h1>
                <h4 class="my-4">Discount <span class="dark-green fs-5">30% Off</span> for Loyal Growth Member</h4>
                <a href="{{route('products.index')}}" class="btn btn-dark text-white btn-discover">SHOP NOW</a>
            </div>
            <div class="wrapper-banner-img wrapper-banner-img  float-end d-none d-sm-block">
                <img src="assets/images/smallplant.jpeg" class="img-fluid w-100 h-100"
                    alt="carousel 1" />
            </div>

        </div>
        <div class="carousel-item">
            <div class="carousel-caption">
                <h1 class="fw-bolder">RAINY SALE</h1>
                <h4 class="my-4">Discount <span class="dark-green fs-5">50% Off</span> for Loyal Growth Member</h4>
                <a href="{{route('products.index')}}" class="btn btn-dark text-white">SHOP NOW</a>
            </div>
            <div class="wrapper-banner-img wrapper-banner-img  float-end d-none d-sm-block">
                <img src="assets/images/rose.webp" class="img-fluid w-100 h-100"
                    alt="carousel 1" />
            </div>
        </div>
        <div class="carousel-item">
            <div class="carousel-caption">
                <h1 class="fw-bolder">BIG SALE</h1>
                <h4 class="my-4">Discount <span class="dark-green fs-5">10% Off</span> for Loyal Growth Member</h4>
                <a href="{{route('products.index')}}" class="btn btn-dark text-white">SHOP NOW</a>
            </div>
            <div class="wrapper-banner-img wrapper-banner-img  float-end d-none d-sm-block">
                <img src="assets/images/rice.jpg" class="img-fluid w-100 h-100"
                    alt="carousel 1" />
            </div>
        </div> -->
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