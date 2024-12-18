<div id="carouselBanner" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($banners as $banner)
        <div class="carousel-item @if($loop->first) active @endif">
            <div class="carousel-caption">
                <h1 class="fw-bolder mb-5 my-lg-5">{{$banner->name}}</h1>
                <h4 class="">Discount <span class="dark-green fs-5 me-2">{{$banner->percentage}}% Off</span> >> <span class="text-info fst-italic fs-4">{{$banner->start_date}} -> {{$banner->end_date}}</span></h4>
                <a href="#todayDeal" class="btn btn-dark text-white btn-discover m-5">SHOP NOW</a>
            </div>
            <div class="wrapper-banner-img wrapper-banner-img  float-end d-none d-sm-block">
                <img src="{{asset($banner->cover)}}" class="img-fluid w-100 h-100"
                    alt="{{$banner->name}}" />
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