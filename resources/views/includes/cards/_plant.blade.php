<a href='{{route("products.detail",["id" => $product->id])}}' class="text-decoration-none">
    <div class="card card-plant shadow-sm my-3">
        <div class="position-relative">
            <div class="card-image">
                <img src="{{asset($product->images->first()->image_url) ?? asset('assets/images/icons/loading.gif')}}" class="card-img-top h-100" alt="{{$product->name}}">
            </div>

            <div class="position-absolute top-0 start-0 m-3">
                <span class="bg-dark text-white  px-2 py-1 @if(!$product->hasDiscount()) d-none @endif">-{{$product->discount->percentage ?? ''}}%</span>
                <span class="bg-success text-white px-2 py-1 @if($product->hasInstore() || $product->pre_order) d-none @endif">Sold Out</span>
                <span class="bg-info text-white px-2 py-1 @if(!$product->pre_order) d-none @endif">Pre Order</span>
            </div>

            <!-- horizontal icons -->
            <div class="card-icon-bar bg-light text-dark text-center rounded-end position-absolute bottom-0 start-0 py-2">

                <span class="btn border border-success px-2 py-1 mx-3 @if($product->pre_order) d-none @endif" data-bs-toggle="tooltip" data-bs-placement="top" title="in stock">{{$product->in_stock}}</span>

                <a href="" class="btn" data-bs-toggle="tooltip" data-bs-placement="top" title="add to wishlist">
                    <i class="far fa-heart fa-lg"></i></a>
                <a href="" class="btn show-modal" data-bs-toggle="tooltip" data-bs-placement="top" title="quick view">
                    <i class="far fa-eye fa-lg"></i></a>
            </div>

            <!-- discount duration -->
            @if($product->hasDiscount())
            <div class="card-icon-bar bg-light flex-column text-center shadow rounded position-absolute bottom-0 end-0 m-2 mb-4 px-2">
                @foreach($product->countDiscountTime() as $time)
                <div class="my-2">
                    <small class="fw-bold fs-6">{{$time[0]}}</small>
                    <small>{{$time[1]}}</small>
                </div>
                @endforeach

                <!-- <div class="my-2">
                    <small class="fw-bold fs-6">3</small>
                    <small>Day</small>
                </div>
                <div class="my-2">
                    <small class="fw-bold fs-6">10</small>
                    <small>Hour</small>
                </div>
                <div class="my-2">
                    <small class="fw-bold fs-6">50</small>
                    <small>Min</small>
                </div>
                <div class="my-2">
                    <small class="fw-bold fs-6">03</small>
                    <small>Sec</small>
                </div> -->

            </div>
            @endif

        </div>
        <div class="card-body text-center">
            <p class="card-title">{{$product->name}}</p>
            <span class="dark-green fw-bold"> {{$product->getPrice()}} MMK</span>
            <small class="text-decoration-line-through text-muted fw-small fw-light px-2 @if(!$product->hasDiscount()) d-none @endif">{{$product->price}} MMK</small>
        </div>
    </div>
</a>