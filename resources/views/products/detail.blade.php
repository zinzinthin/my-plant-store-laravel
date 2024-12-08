@extends('layouts.app')

@section('title','Product')

@section('content')
<div class="container-lg">
    <div class="row g-5 py-5">
        <div class="col-lg-6">
            <div id="carouselShopDetail" class="carousel slide">
                <div class="carousel-inner border">

                    <div class="carousel-item active">
                        <div class="img-box">
                            <img src="{{asset('assets/images/lime.webp')}}" class="img-scale" alt="...">
                        </div>

                    </div>
                    <div class="carousel-item">
                        <div class="img-box">
                            <img src="{{asset('assets/images/lime1.jpeg')}}" class="img-scale" alt="...">
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="img-box">
                            <img src="{{asset('assets/images/lime.jpeg')}}" class="img-scale" alt="...">
                        </div>
                    </div>

                </div>
            </div>

            <div class="row thumnail mt-3">
                <div class="col-4">
                    <img src="{{asset('assets/images/lime.webp')}}" class="card img-fluid active" data-bs-target="#carouselShopDetail" data-bs-slide-to="0" alt="...">
                </div>
                <div class="col-4">
                    <img src="{{asset('assets/images/lime1.jpeg')}}" class="card img-fluid" data-bs-target="#carouselShopDetail" data-bs-slide-to="1" alt="...">
                </div>
                <div class="col-4">
                    <img src="{{asset('assets/images/lime.jpeg')}}" class="card img-fluid" data-bs-target="#carouselShopDetail" data-bs-slide-to="2" alt="...">
                </div>
            </div>
        </div>
        <div class="col-lg-6 shop-item-detail">
            <form action="" method="">

                <div class="shadow-sm pb-3">

                    <h4>{{$product->name}}</h4>
                    <h6 class="d-inline dark-green pe-2">10000MMK</h6><small class="text-decoration-line-through">{{$product->price}}MMK</small>
                    <div class="d-flex pt-3">
                        <small class="text-center bg-dark text-white rounded-pill p-3 me-2">02 D</small>
                        <small class="text-center bg-dark text-white rounded-pill p-3 me-2">09 Hr</small>
                        <small class="text-center bg-dark text-white rounded-pill p-3 me-2">50 Min</small>
                        <small class="text-center bg-dark text-white rounded-pill p-3 me-2">33 Sec</small>
                    </div>

                </div>

                <p class="justify-content-between lh-lg py-3">{{$product->description}}</p>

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