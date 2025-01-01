@extends('layouts.app')

@section('title', 'Shop')

@section('content')
<div class="container-lg">
    <nav class="mt-3 me-3" aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-end">
            <li class="breadcrumb-item"><a href='{{route("$lang.home")}}'>Home</a></li>
            <li class="breadcrumb-item"><a href='{{route("$lang.products.index")}}'>Plants</a></li>
            <li class="breadcrumb-item " aria-current="page">{{$breadcurmb}}</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-lg-3 order-2 order-lg-1 custom-searchbar p-lg-0">
            @include('products._sidebar')
        </div>

        <div class="col-lg-9 order-1 order-lg-2">
            <!-- sorted by ... -->
            <div class="mx-md-3">
                <div class="row selectbox-bar p-3 p-md-2">
                    <div class="col-lg-8 d-lg-flex align-items-center">
                        <label for="selectCategory" class="fw-bold ps-2">sorted by : </label>
                        <select id="selectCategory" class="form-select" aria-label="Default select example">
                            <option selected>newest</option>
                            <option value="1">price</option>
                            <option value="2">name</option>
                            <option value="3">latest</option>
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <p class="float-end pe-2 m-lg-2 my-0">showing {{count($products)}} of {{$total}} results</p>
                    </div>
                </div>
            </div>


            <div class="d-flex justify-content-center align-items-center @if(count($products) > 0) d-none @endif" style="height: 50vh;">
                <img src="{{asset('assets/images/icons/nofound.avif')}}" alt="" srcset="" width="250" height="250">
            </div>

            <!-- show results -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-2 my-3">
                @foreach($products as $product)
                <div class="col">
                    @include('includes.cards._plant')
                </div>
                @endforeach

            </div>

            <div class="nav d-flex justify-content-center my-5">
                {{$products->links()}}
            </div>

        </div>

    </div>
</div>
<!-- start modal section -->
@include('includes.modals._quickview')
<!-- end modal section -->
@endsection