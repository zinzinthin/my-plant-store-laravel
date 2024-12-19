<div id="carouselBanner" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($banners as $banner)
        @php
        $notdiscount = is_null($banner->discount_id) ? true : false;
        @endphp
        <div class="carousel-item @if($loop->first) active @endif">
            <div class="carousel-caption">
                <h1 class="fw-bolder mb-5 my-lg-5" style="letter-spacing: .2rem;">{{$banner->title}}</h1>
                @if($notdiscount)
                <h4>{{$banner->description}}</h4>
                @else
                <h4>
                    Discount <span class="dark-green fw-bold fs-5 me-2">{{$banner->discount->percentage ?? ''}}% Off</span>
                    >> <span class="text-info fst-italic fs-4">{{$banner->discount->start_date ?? ''}} -> {{$banner->discount->end_date ?? ''}}</span>
                </h4>
                @endif
                <a href="{{$notdiscount ? route('products.index') : '#todayDeal'}}" class="btn btn-dark text-white btn-discover m-5">SHOP NOW</a>
            </div>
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