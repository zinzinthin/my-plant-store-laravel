<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Loyal Growth')</title>

    <link rel="shortcut icon" href="assets/images/icons/logo.png" type="image/png">
    <!-- bootstrap css1 js1 -->
    <link rel="stylesheet" href="assets/css/bootstrap5.2.min.css">
    <!-- fontawesome css1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <!-- custom css1 js1 -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg sticky-top navbar-light bg-light d-block py-lg-0 shadow-sm">

        <div class="container-lg d-none d-lg-flex autohide">
            <div class="">If you can't find the product you want, please contact us at 09-123456789.</div>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a href="javascript:void(0)" id="dropdownLanguage" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">SELECT LANGUAGE&nbsp;</a>
                    <ul class="dropdown-menu" aria-labelledby="dropdownLanguage">
                        <li class=""><a href="javascript:void(0)" class="dropdown-item">Myanmar</a></li>
                        <li class=""><a href="javascript:void(0)" class="dropdown-item">English</a></li>
                    </ul>
                </li>
            </ul>
        </div>

        <div class="border-top border-bottom autohide">
            <div class="container-lg d-flex justify-content-between align-items-center w-100">
                <a href="home.php" class="navbar-brand">
                    <div class="logo px-3">
                        <h3>LG</h3>
                    </div>
                </a>

                <div id="" class="collapse navbar-collapse d-none d-lg-flex">
                    <form name="searchbar" class="mx-auto w-50">
                        <div class="input-group">
                            <input class="form-control rounded-pill" type="search" placeholder="Search..." aria-label="Search">
                        </div>
                    </form>

                    <div class="notibar d-flex justify-content-center border-start border-end py-1">
                        <div class="dropdown mx-3">
                            <a href="javascript:void(0)" id="shoppingCartDropdown" class="text-decoration-none" role="buttom" data-bs-toggle="dropdown">
                                <i class="fas fa-cart-arrow-down fa-lg"></i>
                                <span class="badge bg-light-green rounded-circle position-absolute top-0 translate-middle">1</span>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="shoppingCartDropdown">
                                <li><a href="javascript:void(0)" class="dropdown-item">Cart is empty.</a></li>
                            </ul>
                        </div>
                        <div class="mx-3">
                            <a href="javascript:void(0)" class="text-decoration-none position-relative">
                                <i class="fas fa-bell fa-lg"></i>
                                <span class="badge bg-danger rounded-circle position-absolute top-0 translate-middle">5</span>
                            </a>
                        </div>
                        <div class="dropdown mx-3">
                            <a href="javascript:void(0)" id="userDropdown" class="text-decoration-none" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-cog fa-lg"></i>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                <li><a href="layouts/auth/login.php" class="dropdown-item">Profile</a></li>
                                <li><a href="javascript:void(0)" class="dropdown-item">Checkout</a></li>
                                <li><a href="javascript:void(0)" class="dropdown-item">Wishlist</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="">
                    <a href="javascript:void(0)" class="text-decoration-none text-dark mx-2 d-lg-none">
                        <i class="fas fa-cart-arrow-down fa-lg"></i>
                        <span class="badge bg-light-green rounded-circle translate-middle">1</span>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
            </div>
        </div>

        <div class="container-lg">
            <div class="wrapper-category dropdown text-nowrap">

                <a href="javascript:void(0)"
                    class="text-decoration-none text-dark d-block p-3 px-lg-0 py-lg-0"
                    role="button"
                    data-bs-toggle="dropdown">
                    <span class="me-2">
                        <i class="fas fa-stream"></i>
                    </span>
                    <small>CATEGORIES</small>
                </a>

                <ul class="dropdown-menu w-100">

                    <li><a class="dropdown-item" href="javascript:void(0)"><img src="assets/images/icons/flower.jpeg" class="rounded-circle me-2" width="30" height="30" alt="flower" />Flowers</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0)"><img src="assets/images/icons/rice.png" class="rounded-circle me-2" width="30" height="30" alt="seed" />Seeds</a></li>

                    <li class="dropend">
                        <a href="javascript:void(0)"
                            class="dropdown-item custom"
                            role="button"
                            data-bs-toggle="dropdown">
                            <img src="assets/images/icons/vegetable.webp" class="rounded-circle me-2" width="30" height="30" alt="vegetable" />Vegetables
                            <small><i class="fas fa-plus fa-sm"></i></small>
                        </a>
                        <ul class="dropdown-menu w-100">
                            <li><a class="dropdown-item" href="javascript:void(0)">
                                    <img src="assets/images/icons/fruit.png" class="rounded-circle bg-white me-2" width="30" height="30" alt="vegetable" />Fruits
                                </a>
                            </li>
                            <li><a class="dropdown-item" href="javascript:void(0)"><img src="assets/images/icons/leaf.webp" class="rounded-circle bg-white me-2" width="30" height="30" alt="vegetable" />Leafy greens</a></li>
                        </ul>
                    </li>

                    <li class="dropend">
                        <a href="javascript:void(0)"
                            class="dropdown-item custom"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img src="assets/images/icons/trees.png" class="rounded-circle bg-white me-2" width="30" height="30" alt="tree" />Trees
                            <small><i class="fas fa-plus fa-sm"></i></small>
                        </a>
                        <ul class="dropdown-menu w-100">
                            <li><a class="dropdown-item" href="javascript:void(0)"><img src="assets/images/icons/mango.jpeg" class="rounded-circle bg-white me-2" width="30" height="30" alt="drupe" />Drupes</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)"><img src="assets/images/icons/nut.png" class="rounded-circle bg-white me-2" width="30" height="30" alt="nut" />Nut</a></li>

                            <li class="dropend">
                                <a href="javascript:void(0)"
                                    class="dropdown-item custom"
                                    role="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <img src="assets/images/icons/trees.jpeg" class="rounded-circle bg-white me-2" width="30" height="30" alt="timber" />Timber
                                    <small><i class="fas fa-plus fa-sm"></i></small>
                                </a>
                                <ul class="dropdown-menu w-100">
                                    <li><a class="dropdown-item" href="javascript:void(0)"><img src="assets/images/icons/hardwood.jpeg" class="rounded-circle bg-white me-2" width="30" height="30" alt="hard wood" />Hardwoods</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)"><img src="assets/images/icons/softwood.jpeg" class="rounded-circle bg-white me-2" width="30" height="30" alt="soft wood" />Softwoods</a></li>
                                </ul>
                            </li>

                        </ul>
                    </li>
                </ul>
            </div>
            <div id="navbarContent" class="collapse navbar-collapse">

                <!-- start sidebar -->
                <div class="d-block d-lg-none mx-3">
                    <div class="py-4">
                        <button type="button" class="btn-close float-end" aria-label="Close"></button>
                    </div>

                    <form name="searchbar" class="mx-auto w-100 mt-5">
                        <div class="input-group">
                            <input class="form-control rounded-pill" type="search" placeholder="Search..." aria-label="Search">
                        </div>
                    </form>

                    <div class="notibar d-flex justify-content-center mx-auto mt-4">
                        <div class="dropdown mx-3">
                            <a href="javascript:void(0)" id="shoppingCartDropdown" class="text-decoration-none position-relative" role="buttom" data-bs-toggle="dropdown">
                                <i class="fas fa-cart-arrow-down fa-lg"></i>
                                <span class="badge bg-light-green rounded-circle position-absolute top-0 translate-middle">1</span>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="shoppingCartDropdown">
                                <li><a href="javascript:void(0)" class="dropdown-item">Cart is empty.</a></li>

                            </ul>
                        </div>
                        <div class="mx-3">
                            <a href="javascript:void(0)" class="text-decoration-none position-relative">
                                <i class="fas fa-bell fa-lg"></i>
                                <span class="badge bg-danger rounded-circle position-absolute top-0 translate-middle">5</span>
                            </a>
                        </div>
                        <div class="dropdown mx-3">
                            <a href="javascript:void(0)" id="userDropdown" class="text-decoration-none" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-cog fa-lg"></i>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                <li><a href="layouts/auth/login.php" class="dropdown-item">Profile</a></li>
                                <li><a href="javascript:void(0)" class="dropdown-item">Checkout</a></li>
                                <li><a href="javascript:void(0)" class="dropdown-item">Wishlist</a></li>
                                <li><a href="javascript:void(0)" class="dropdown-item">Language</a></li>
                            </ul>
                        </div>
                    </div>

                </div>
                <!-- end sidebar -->

                <ul class="navbar-nav text-nowrap  border-start ps-3">
                    <li class="nav-item px-lg-3 my-2"><a href="home.php" class="nav-link active"><span class="d-inline d-lg-none mx-2"><i class="fas fa-home"></i></span>HOME</a></li>
                    <li class="nav-item px-lg-3 my-2"><a href="shop.php" class="nav-link"><span class="d-inline d-lg-none mx-2"><i class="fas fa-store"></i></span>SHOP</a></li>
                    <li class="nav-item px-lg-3 my-2"><a href="blog.php" class="nav-link"><span class="d-inline d-lg-none mx-2"><i class="fab fa-blogger"></i></span>BLOG</a></li>
                    <li class="nav-item px-lg-3 my-2"><a href="contact.php" class="nav-link"><span class="d-inline d-lg-none mx-2"><i class="fas fa-location-arrow"></i></span>CONTACT</a></li>
                    <li class="nav-item px-lg-3 my-2"><a href="aboutus.php" class="nav-link"><span class="d-inline d-lg-none mx-2"><i class="fas fa-info-circle"></i></span>ABOUT US</a></li>
                </ul>
                <div class="d-lg-none d-block call-support">
                    <p class="text-center "> <img src="assets/images/icons/call-support.png" width="30px" height="30px" alt="" srcset=""> : +95 9256557395</p>
                </div>

            </div>
        </div>

    </nav>
    @yield('content')

    <footer class="border-top pt-5 overflow-hidden">
        <div class="container-lg">
            <div class="row gy-3 gy-md-5">
                <div class="col-lg-3 ">
                    <div class="wrapper-column">
                        <h5>Information</h5>
                        <div class="underline"></div>
                        <ul class="nav flex-column py-4">
                            <li class="nav-item"><a href="javascript:void(0)" class="nav-link">My Account</a></li>
                            <li class="nav-item"><a href="javascript:void(0)" class="nav-link">Shopping Cart</a></li>
                            <li class="nav-item"><a href="javascript:void(0)" class="nav-link">Checkout</a></li>
                            <li class="nav-item"><a href="javascript:void(0)" class="nav-link">Shop</a></li>
                            <li class="nav-item"><a href="javascript:void(0)" class="nav-link">Order History</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="wrapper-column">
                        <h1 class="fw-bold">Loyal Growth Nursery</h1>
                        <div class="social-icon m-3">
                            <a href="javascript:void(0)" class="btn rounded-circle px-3 mx-1"><i class="fab fa-facebook-f"></i></a>
                            <a href="javascript:void(0)" class="btn rounded-circle mx-1"><i class="fab fa-telegram-plane"></i></a>
                            <a href="javascript:void(0)" class="btn rounded-circle mx-1"><i class="fas fa-envelope"></i></a>
                            <a href="javascript:void(0)" class="btn rounded-circle mx-1"><i class="fab fa-instagram"></i></a>
                        </div>
                        <p class="d-none d-lg-block p-3">We Work All The Holidays</p>
                    </div>

                </div>
                <div class="col-lg-3">
                    <div class="wrapper-column">
                        <h5>Customer Service</h5>
                        <div class="underline"></div>
                        <ul class="nav flex-column py-4">
                            <li class="nav-item"><a href="javascript:void(0)" class="nav-link">Contact Us</a></li>
                            <li class="nav-item"><a href="javascript:void(0)" class="nav-link">Terms of use</a></li>
                            <li class="nav-item"><a href="javascript:void(0)" class="nav-link">Privacy Policy</a></li>
                            <li class="nav-item"><a href="javascript:void(0)" class="nav-link">Site Map</a></li>
                            <li class="nav-item"><a href="javascript:void(0)" class="nav-link">Help</a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <div class=" border-top py-3 text-center">
            Copyright © <?= date("Y"); ?> All Right Reserved.
        </div>
    </footer>


    <!-- main js -->
    <!-- <script src="https://code.jquery.com/jquery-3.7.1.js"></script> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script> 
<script src='https://use.fontawesome.com/releases/v5.2.0/js/all.js'></script> -->

    <!-- jquery js1 -->
    <script src="assets/js/jquery.js"></script>
    <!-- bootstrap css1 js1 -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!-- custom css1 js1 -->
    <script src="assets/js/style.js"></script>

</body>

</html>
</body>

</html>