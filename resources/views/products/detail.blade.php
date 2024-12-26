@extends('layouts.app')

@section('title','Product')

@section('content')

<div class="container-lg">

    <nav class="mt-3 me-3" aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-end">
            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{route('products.index')}}">Plants</a></li>
            <li class="breadcrumb-item active" aria-current="page">Details</li>
        </ol>
    </nav>

    <div class="row g-5 pb-5">

        <!-- start left side -->
        <div class="col-lg-6">
            <div class="shadow-sm pb-3 mb-3">

                <div class="">
                    <strong class="fs-3">{{$product->name}}
                        <span class="bg-warning p-2 ms-2 @if(!$product->hasDiscount()) d-none @endif" style="clip-path: polygon(50% 0%, 90% 20%, 100% 60%, 75% 100%, 25% 100%, 0% 60%, 10% 20%);"> - {{$product->discount->percentage ?? ''}}%</span>

                    </strong>
                    <span class="float-end bg-danger text-white ps-2 pe-4 py-1 mt-3 me-2 @if($product->hasInstore() || $product->pre_order) d-none @endif" style="clip-path: polygon(0% 0%, 75% 0%, 100% 50%, 75% 100%, 0% 100%);" >Sold Out</span>
                    <span class="float-end bg-info text-white ps-2 pe-4 py-1 mt-3 me-2 @if(!$product->pre_order) d-none @endif" style="clip-path: polygon(0% 0%, 75% 0%, 100% 50%, 75% 100%, 0% 100%);" >Pre Order</span>
                </div>

                @if($product->hasDiscount())
                <div class="d-flex pt-3">
                    @foreach($product->countDiscountTime() as $time)
                    <small class="text-center bg-dark text-white rounded-pill p-2 me-2">{{"$time[0] $time[1]"}}</small>
                    @endforeach
                </div>
                @endif
                
            </div>
            <div id="carouselShopDetail" class="carousel slide px-3">
                <div class="carousel-inner border">

                    @foreach($product->images as $image)
                    <div class="carousel-item @if($loop->first) active @endif">
                        <div class="img-box">
                            <img src="{{asset($image->image_url) ?? asset(assets/images/icons/loading.gif)}}" class="img-scale" alt="{{$product->name}}">
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            <div class="thumnail mt-3">
                @for($i=0;$i < count($product->images);$i++)
                    <div class="thumnail-image me-2 @if($i == 0) active @endif">
                        <img src="{{asset($product->images[$i]->image_url) ?? asset(assets/images/icons/loading.gif)}}" class="card img-fluid" data-bs-target="#carouselShopDetail" data-bs-slide-to="{{$i}}" alt="{{$product->name}}">
                    </div>
                    @endfor
            </div>
        </div>
        <!-- end left side -->

        <!-- start right side -->
        <div class="col-lg-6">

            <ul id="shopDetail" class="ps-3">
                <li class="my-3">
                    <strong>Price</strong>
                    <span class="px-3">:</span>
                    <span class="dark-green fw-bold"> {{$product->getPrice()}} MMK</span>
                    <small class="text-decoration-line-through text-muted fw-small fw-light px-2 @if(!$product->hasDiscount()) d-none @endif">{{$product->price}} MMK</small>
                </li>
                <li class="my-3 @if($product->pre_order) d-none @endif">
                    <strong>In Stock</strong>
                    <span class="px-3">:</span>
                    <span id="inStock">{{$product->in_stock}}</span>
                </li>
                <li class="my-3">
                    <strong>{{($product->size->size == 'seeds') ? 'Product Type' : 'Available Sizes' }}</strong>
                    <span class="px-3">:</span>
                    <span class="me-3">{{$product->size->size}}</span>
                    @foreach($product->getSameProducts() as $sameproduct)
                    <a href='{{route("products.detail",["id" => $sameproduct->id]) }}' class="px-3 border-start">{{$sameproduct->size->size}}</a>
                    @endforeach
                </li>
                <li class="my-3">
                    <strong>Description</strong>
                    <span class="px-3">:</span>
                    <span>{{$product->description ?? ''}}</span>
                </li>

            </ul>

            <p class="justify-content-between lh-lg py-3">{{$product->detail}}</p>

            <form action="" method="">
                <div class="d-flex text-nowrap mb-5">
                    <label for="quantity" class="me-3">Quantity <span class="px-2">:</span> </label>
                    <div class="input-group w-50">
                        <button type="button" id="decreaseBtn" class="btn btn-lg btn-outline-success fw-bold px-4"> - </button>
                        <input type="number" name="" id="quantity" class="form-control text-center" value="1" min="1">
                        <button type="button" id="increaseBtn" class="btn btn-lg btn-outline-success fw-bold px-4"> + </button>
                    </div>
                </div>
                <div class="mb-5">
                    <a href="javascript:void(0)" id="btn-add-to-cart" class="btn btn-custom-green me-4 w-50">ADD TO CART</a>
                    <a href="javascript:void(0)" id="btn-wishlist" class="btn btn-custom-green rounded-circle px-3" title="Wishlist"><i class="fas fa-heart"></i></a>
                </div>

                <div class="mb-3">
                    <input type="checkbox" name="" id="" class="me-2">
                    I agree with the terms and conditions
                </div>
                <input type="submit" name="" id="btn-buy-now" class="btn btn-custom-green w-75" value="BUY NOW">
            </form>

            <div class="mt-5">

                <a href="{{ url()->previous() }}" class="btn-previous text-decoration-none text-dark">
                    <span class="pe-2"><i class="fas fa-long-arrow-alt-left"></i></span>
                    Perious Page
                </a>
            </div>

        </div>
        <!-- end right side -->
    </div>
</div>

<div class="container-fluid p-lg-5">
    <h4 class="fw-bold ms-3 @if(count($product->getProductsByTags($product)) == 0) d-none @endif">You may also like</h4>
    <div class="d-flex flex-nowrap row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4">
        @foreach($product->getProductsByTags($product) as $product)
        <div class="col">
            @include('includes.cards._plant')
        </div>
        @endforeach
    </div>
</div>
@endsection