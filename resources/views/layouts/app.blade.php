<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Loyal Growth Nursery')</title>

    <link rel="shortcut icon" href="{{asset('assets/images/icons/logo.png')}}" type="image/png">
    <!-- bootstrap css1 js1 -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap5.2.min.css')}}">
    <!-- fontawesome css1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

    <!-- custom css2 js1 -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="" id="languageStyle">
</head>

<?php

use Illuminate\Support\Facades\App;

$locale = App::getLocale();
?>

<body>

    @include("layouts._navigation")

    @yield('content')

    @include('layouts._footer')

    <!-- start modal section -->
    @include('includes.modals._auth')
    <!-- end modal section -->


    <!-- main js -->
    <!-- <script src="https://code.jquery.com/jquery-3.7.1.js"></script> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script> 
<script src='https://use.fontawesome.com/releases/v5.2.0/js/all.js'></script> -->

    <!-- jquery js1 -->
    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <!-- bootstrap css1 js1 -->
    <script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>
    <!-- custom css2 js1 -->
    <script src="{{asset('assets/js/style.js')}}"></script>

</body>

</html>
</body>

</html>