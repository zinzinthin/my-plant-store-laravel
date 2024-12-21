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
        <div class="col-lg-6">
            <div id="carouselShopDetail" class="carousel slide">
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
        <div class="col-lg-6 shop-item-detail">
            <form action="" method="">

                <div class="shadow-sm pb-3">

                    <h4>{{$product->name}}</h4>
                    <h6 class="d-inline dark-green pe-2">10000 MMK</h6><small class="text-decoration-line-through">{{$product->price}} MMK</small>
                    <div class="d-flex pt-3">
                        <small class="text-center bg-dark text-white rounded-pill p-3 me-2">02 D</small>
                        <small class="text-center bg-dark text-white rounded-pill p-3 me-2">09 Hr</small>
                        <small class="text-center bg-dark text-white rounded-pill p-3 me-2">50 Min</small>
                        <small class="text-center bg-dark text-white rounded-pill p-3 me-2">33 Sec</small>
                    </div>

                </div>

                <p class="justify-content-between lh-lg py-3">{{$product->detail}}</p>

                <div class="input-group pb-3">
                    <label for="">In Stock <span class="px-3">:</span> </label>
                    <p id="inStock" class="mx-3">{{$product->in_stock}}</p>
                </div>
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
    </div>
</div>
@endsection