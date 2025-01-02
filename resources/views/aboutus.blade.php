@extends('layouts.app')
@section('title',"About Us")
@section('content')

<div class="container pt-md-5 pb-5">
    <div class="row my-sm-5 g-3 g-lg-0">
        <div class="col-lg-6">
            <img src='{{asset("assets/images/aboutus.jpg")}}' class="img-fluid d-block d-lg-none img-aboutus" alt="" sizes="" srcset="">
            <img src='{{asset("assets/images/aboutus.jpg")}}' class="img-fluid d-none d-lg-block img-aboutus-lg w-100" alt="" sizes="" srcset="">
        </div>
        <div class="col-lg-6 d-flex flex-column justify-content-center">
            <h3 class="text-center py-3">About Us</h3>
            <p class="text-justify lh-lg ps-md-3">
            Our nursery is known for its variety of plants and eco-friendly practices. We offer personalized customer service and expert advice to help you choose the perfect plants for your home or garden. Visit us in Yangon to explore our beautiful collection and take home a piece of nature today.
            </p>
        </div>
    </div>
</div>

@endsection