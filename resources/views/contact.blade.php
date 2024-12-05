@extends('layouts.app')
@section('title',"Contact")
@section('content')
<div class="map" style="height: 500px;">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2510.849473372629!2d97.38035992524755!3d16.78341797899725!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c2eb0027f9fd4f%3A0xf0b7bd03ded70b2a!2sLoyal%20Growth%20Nursery!5e0!3m2!1sen!2smm!4v1728030487549!5m2!1sen!2smm" class="w-100 h-100" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
<div class="row mx-lg-5 my-5">
    <div class="col-lg-6">
        <form class="p-5 px-md-3" action="" method="">
            <h4>Contact Us</h4>
            <input type="text" name="" id="" class="form-control p-3 my-3" placeholder="Name" required>
            <input type="email" name="" id="" class="form-control p-3 my-3" placeholder="Email" required>
            <input type="text" name="" id="" class="form-control p-3 my-3" placeholder="Subject" required>
            <textarea name="" id="" class="form-control p-3 my-3" rows="5" placeholder="Message" required></textarea>
            <input type="submit" id="btn-contact" class="btn btn-dark rounded float-end px-3" value="Submit">
        </form>
    </div>
    <div class="col-lg-6">
        <div class="p-5 px-md-3">
            <h4>Get Office Info</h4>
            <div class="border p-3 my-3">
               <span class="pe-3"><i class="fas fa-building"></i></span> Address : Yangon, Myanmar
            </div>
            <div class="border p-3 my-3">
               <span class="pe-3"><i class="fas fa-phone-alt"></i></span> Phone Number : 09771178590
            </div>
            <div class="border p-3 my-3">
               <span class="pe-3"><i class="fas fa-envelope"></i></span> Email Address : loyalgrowthnursery@gmail.com
            </div>

        </div>
    </div>
</div>
@endsection