<nav class="navbar navbar-expand-lg sticky-top navbar-light bg-light d-block py-lg-0 shadow-sm">

    <div id="language-bar" class="container-lg d-none d-lg-flex">
        <div class="small">If you can't find the product you want, please contact us at 09-123456789.</div>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a href="javascript:void(0)" id="dropdownLanguage" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">LANGUAGE&nbsp;</a>
                <ul class="dropdown-menu" aria-labelledby="dropdownLanguage">
                    <li class=""><a href="javascript:void(0)" class="dropdown-item"><img src="{{asset('assets/images/icons/flag-my.png')}}" class="pe-2" width="25" height="20" alt="" srcset="">Myanmar</a></li>
                    <li class=""><a href="javascript:void(0)" class="dropdown-item"><img src="{{asset('assets/images/icons/flag-en.png')}}" class="pe-2" width="25" height="20" alt="" srcset="">English</a></li>
                </ul>
            </li>
        </ul>
    </div>

    <div class="border-top border-bottom autohide">
        <div class="container-lg d-flex justify-content-between align-items-center w-100">
            <a href="home.php" class="navbar-brand d-flex aligin-items-center">
                <div class="logo px-3">
                    <h4>LG</h4>
                </div>
                <div class="ms-1 mt-auto">
                    <h6 class="ps-1 m-0">Loyal</h6>
                    <h6 class="border-top border-end border-2 border-info rounded-pill px-2 m-0">Growth</h6>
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
                            <li><a href="layouts/auth/login.php" class="dropdown-item">Account</a></li>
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
                class="text-decoration-none text-dark d-block p-3 p-lg-0"
                role="button"
                data-bs-toggle="dropdown">
                <span class="me-2">
                    <i class="fas fa-stream"></i>
                </span>
                <small>CATEGORIES</small>
            </a>

            <ul class="dropdown-menu w-100">

                <li><a class="dropdown-item" href="javascript:void(0)"><img src="{{asset('assets/images/icons/flower.jpeg')}}" class="rounded-circle me-2" width="30" height="30" alt="flower" />Flowers</a></li>
                <li><a class="dropdown-item" href="javascript:void(0)"><img src="{{asset('assets/images/icons/rice.png')}}" class="rounded-circle me-2" width="30" height="30" alt="seed" />Seeds</a></li>

                <li class="dropend">
                    <a href="javascript:void(0)"
                        class="dropdown-item custom"
                        role="button"
                        data-bs-toggle="dropdown">
                        <img src="{{asset('assets/images/icons/vegetable.webp')}}" class="rounded-circle me-2" width="30" height="30" alt="vegetable" />Vegetables
                        <small><i class="fas fa-plus fa-sm"></i></small>
                    </a>
                    <ul class="dropdown-menu w-100">
                        <li><a class="dropdown-item" href="javascript:void(0)">
                                <img src="{{asset('assets/images/icons/fruit.png')}}" class="rounded-circle bg-white me-2" width="30" height="30" alt="vegetable" />Fruits
                            </a>
                        </li>
                        <li><a class="dropdown-item" href="javascript:void(0)"><img src="{{asset('assets/images/icons/leaf.webp')}}" class="rounded-circle bg-white me-2" width="30" height="30" alt="vegetable" />Leafy greens</a></li>
                    </ul>
                </li>

                <li class="dropend">
                    <a href="javascript:void(0)"
                        class="dropdown-item custom"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img src="{{asset('assets/images/icons/trees.png')}}" class="rounded-circle bg-white me-2" width="30" height="30" alt="tree" />Trees
                        <small><i class="fas fa-plus fa-sm"></i></small>
                    </a>
                    <ul class="dropdown-menu w-100">
                        <li><a class="dropdown-item" href="javascript:void(0)"><img src="{{asset('assets/images/icons/mango.jpeg')}}" class="rounded-circle bg-white me-2" width="30" height="30" alt="drupe" />Drupes</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)"><img src="{{asset('assets/images/icons/nut.png')}}" class="rounded-circle bg-white me-2" width="30" height="30" alt="nut" />Nut</a></li>

                        <li class="dropend">
                            <a href="javascript:void(0)"
                                class="dropdown-item custom"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <img src="{{asset('assets/images/icons/trees.jpeg')}}" class="rounded-circle bg-white me-2" width="30" height="30" alt="timber" />Timber
                                <small><i class="fas fa-plus fa-sm"></i></small>
                            </a>
                            <ul class="dropdown-menu w-100">
                                <li><a class="dropdown-item" href="javascript:void(0)"><img src="{{asset('assets/images/icons/hardwood.jpeg')}}" class="rounded-circle bg-white me-2" width="30" height="30" alt="hard wood" />Hardwoods</a></li>
                                <li><a class="dropdown-item" href="javascript:void(0)"><img src="{{asset('assets/images/icons/softwood.jpeg')}}" class="rounded-circle bg-white me-2" width="30" height="30" alt="soft wood" />Softwoods</a></li>
                            </ul>
                        </li>

                    </ul>
                </li>
            </ul>
        </div>
        <div id="navbarContent" class="collapse navbar-collapse">

           @include('layouts._sidebar')

            <ul class="navbar-nav text-nowrap  border-start ps-3">
                <li class="nav-item px-lg-3 my-2"><a href="{{route('home')}}" class="nav-link py-lg-0 {{request()->routeIs('home')?'active':''}}"><span class="d-inline d-lg-none mx-2"><i class="fas fa-home"></i></span>HOME</a></li>
                <li class="nav-item px-lg-3 my-2"><a href="{{route('products.index')}}" class="nav-link py-lg-0 {{request()->routeIs('products.index')?'active':''}}"><span class="d-inline d-lg-none mx-2"><i class="fas fa-store"></i></span>SHOP</a></li>
                <li class="nav-item px-lg-3 my-2"><a href="{{route('blogs.index')}}" class="nav-link py-lg-0 {{request()->routeIs('blogs.index')?'active':''}}"><span class="d-inline d-lg-none mx-2"><i class="fab fa-blogger"></i></span>BLOG</a></li>
                <li class="nav-item px-lg-3 my-2"><a href="{{route('contact')}}" class="nav-link py-lg-0 {{request()->routeIs('contact')?'active':''}}"><span class="d-inline d-lg-none mx-2"><i class="fas fa-location-arrow"></i></span>CONTACT</a></li>
                <li class="nav-item px-lg-3 my-2"><a href="{{route('aboutus')}}" class="nav-link py-0 {{request()->routeIs('aboutus')?'active':''}}"><span class="d-inline d-lg-none mx-2"><i class="fas fa-info-circle"></i></span>ABOUT US</a></li>
            </ul>
            <div class="d-lg-none d-block call-support">
                <p class="text-center "> <img src="{{asset('assets/images/icons/call-support.png')}}" width="30px" height="30px" alt="" srcset=""> : +95 9256557395</p>
            </div>

        </div>
    </div>

</nav>