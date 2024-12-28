<nav class="navbar navbar-expand-lg sticky-top navbar-light bg-light d-block py-lg-0 shadow-sm">

    <div id="language-bar" class="container-lg d-none d-lg-flex">
        <div class="small">If you can't find the product you want, please contact us at 09-123456789.</div>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a href="javascript:void(0)" id="dropdownLanguage" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">
                    @lang('buttons.language')
                    &nbsp;
                </a>
                <ul class="dropdown-menu" aria-labelledby="dropdownLanguage">
                    <li class=""><a href="locale/my" class="dropdown-item"><img src="assets/images/icons/flag-my.png" class="pe-2" width="25" height="20" alt="" srcset="">မြန်မာ</a></li>
                    <li class=""><a href="locale/en" class="dropdown-item"><img src="assets/images/icons/flag-en.png" class="pe-2" width="25" height="20" alt="" srcset="">English</a></li>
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
                    <h6 class="border-top border-end border-2 border-primary rounded-pill px-2 m-0">Growth</h6>
                </div>
            </a>

            <div id="" class="collapse navbar-collapse d-none d-lg-flex">
                <form name="searchbar" class="mx-auto w-50">
                    <div class="input-group">
                        <input class="form-control rounded-pill" type="search" placeholder="Search..." aria-label="Search">
                    </div>
                </form>

                <div class="notibar d-flex justify-content-center border-start border-end py-1">

                    <a href="javascript:void(0)" id="" class="text-decoration-none me-3" title="Cart is empty">
                        <i class="fas fa-cart-arrow-down fa-lg"></i>
                        <span class="badge bg-light-green rounded-circle translate-middle">0</span>
                    </a>


                    <a href="javascript:void(0)" class="text-decoration-none position-relative me-3" title="Notification">
                        <i class="fas fa-bell fa-lg"></i>
                        <span class="badge bg-danger rounded-circle translate-middle">5</span>
                    </a>

                    <div class="dropdown">
                        <a href="javascript:void(0)" id="userDropdown" class="text-decoration-none" role="button" title="Account" data-bs-toggle="modal" data-bs-target="#authModal">
                            <i class="fas fa-user-cog fa-lg"></i>
                        </a>
                        <!-- <ul class="dropdown-menu d-none" aria-labelledby="userDropdown">
                            <li><a href="layouts/auth/login.php" class="dropdown-item text-uppercase">Sign In</a></li>
                            <li><a href="javascript:void(0)" class="dropdown-item">Checkout</a></li>
                            <li><a href="javascript:void(0)" class="dropdown-item">Wishlist</a></li>
                        </ul> -->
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
        <div class="wrapper-category dropdown text-nowrap py-lg-2">

            <a href="javascript:void(0)"
                class="text-decoration-none text-dark d-block p-3 p-lg-0"
                role="button"
                data-bs-toggle="dropdown">
                <span class="me-2">
                    <i class="fas fa-stream"></i>
                </span>
                <small>CATEGORIES</small>
                <span class="float-end d-lg-none"><i class="fa-solid fa-angle-down"></i></span>
            </a>

            <ul class="dropdown-menu w-100">

                @foreach($categories as $category)
                    @include('includes.lists._category',['category' => $category])
                @endforeach

            </ul>
        </div>
        <div id="navbarContent" class="collapse navbar-collapse">

            @include('layouts._sidebar')

            <ul class="navbar-nav text-nowrap  border-start ps-3">
                <li class="nav-item px-lg-3 my-2"><a href="{{route('home')}}" class="nav-link py-lg-0 {{request()->routeIs('home')?'active':''}}"><span class="d-inline d-lg-none mx-2"><i class="fas fa-home"></i></span>HOME</a></li>
                <li class="nav-item px-lg-3 my-2"><a href="{{route('products.index')}}" class="nav-link py-lg-0 {{ request()->is('products*') || request()->is('collections*') || request()->is('categories*') ? 'active' : '' }} "><span class="d-inline d-lg-none mx-2"><i class="fas fa-store"></i></span>SHOP</a></li>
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