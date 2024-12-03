@extends('../layouts.app')

@section('title','Shop')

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
            <div class="shadow-sm pb-3">

                <h4>Lime</h4>
                <h6 class="d-inline dark-green pe-2">10000MMK</h6><small class="text-decoration-line-through">12000MMK</small>
                <div class="d-flex pt-3">
                    <small class="text-center bg-dark text-white rounded-pill p-3 me-2">02 D</small>
                    <small class="text-center bg-dark text-white rounded-pill p-3 me-2">09 Hr</small>
                    <small class="text-center bg-dark text-white rounded-pill p-3 me-2">50 Min</small>
                    <small class="text-center bg-dark text-white rounded-pill p-3 me-2">33 Sec</small>
                </div>

            </div>
            <p class="py-3">
                There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.
                There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.
                There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.
            </p>
            <form action="" method="">
                <div class="input-group mb-5">
                    <label for="quantity">Quantity : </label>
                    <input type="number" name="" id="quantity" class="form-control rounded-pill px-3  ms-3" value="1" min="1">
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
                    Go to Perious Page
                </a>
            </div>

        </div>
    </div>
</div>
@endsection