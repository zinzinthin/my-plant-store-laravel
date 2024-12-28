@extends('layouts.app')

@section('content')

@include('partials._banner')

<!-- start container - our services, plant collections, new arrivals -->
<div class="container-lg">

    <!-- our services -->
    <section class="row row-cols-1 row-cols-lg-3 our-service g-3 my-5">

        <div class="col d-flex align-items-center">
            <div class="px-3">
                <span class="light-green"><i class="fas fa-truck fa-3x"></i></span>
            </div>
            <div class="float-end">
                <h5 class="fw-bold">@lang('titles.service1')</h5>
                <p>Free shipping near Yangon for all orders over 1,000,000 Kyats.</p>
            </div>
        </div>

        <div class="col d-flex align-items-center">
            <div class="px-3">
                <span class="light-green">
                    <i class="fas fa-money-check-alt fa-3x"></i>
                </span>
            </div>
            <div class="float-end">
                <h5 class="fw-bold">@lang('titles.service2')</h5>
                <p>With our payment gateway, don’t worry about your information.</p>
            </div>
        </div>

        <div class="col d-flex align-items-center">
            <div class="px-3">
                <span class="light-green">
                    <i class="fas fa-clock fa-3x"></i>
                </span>
            </div>
            <div class="float-end ">
                <h5 class="fw-bold">@lang('titles.service3')</h5>
                <p>Our customer support is available 24/7, so you can reach us anytime, day or night.</p>
            </div>
        </div>


    </section>
    <!-- /our services -->

    <!--plant collections  -->
    <secton class="plant-collection horizontal-scroll my-5">

        @foreach($collections as $collection)
        <div class="card shadow me-3 @if(!$loop->last) me-lg-5 @endif">
            <div class="d-flex align-items-center w-100 h-100">
                <div class="ps-3 w-50">
                    <p class="fs-5">{{$collection->label->name}} Products</p>
                    <h2 class="mb-5">Plants <br /> For {{$collection->name}}</h2>
                    <a href="{{route('collections.show',['collection' => $collection]) }}" class="d-block card-link dark-green text-center">@lang('buttons.buynow')</a>
                </div>
                <img src="{{asset($collection->cover)}}" class="img-fluid rounded-end float-end w-50 h-100" alt="{{$collection->name}}" srcset="">
            </div>
        </div>
        @endforeach

    </secton>
    <!-- /plant collections -->

    <section class="new-arrival my-5">
        @include('partials._newarrival')
    </section>

</div>
<!-- end container - our services, plant collections, new arrivals -->

<!-- start - today deals, preorder, latest blog -->
<div class="container-fluid">

    <section id="todayDeal" class="today-deal my-5">
        @include('partials._todaydeal')
    </section>

    <section class="pre-order my-5">
        @include('partials._preorder')
    </section>

    <section class="mt-5" style="background-color: #eaf0e1;">
        @include('partials._latestblog')
    </section>

</div>
<!-- end - today deals, preorder, latest blog -->

<!-- start modal section -->
@include('includes.modals._quickview')
<!-- end modal section -->

@endsection