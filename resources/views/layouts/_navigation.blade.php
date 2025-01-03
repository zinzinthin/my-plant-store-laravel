<nav class="navbar navbar-expand-lg sticky-top navbar-light bg-light d-block py-lg-0 shadow-sm">

    <div id="language-bar" class="container-lg d-none d-lg-flex py-0">
        <small>@lang('labels.support')</small>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a href="javascript:void(0)" id="dropdownLanguage" class="nav-link dropdown-toggle small" role="button" data-bs-toggle="dropdown">
                    @lang('buttons.language')
                    &nbsp;
                </a>
                <ul class="dropdown-menu" aria-labelledby="dropdownLanguage">
                    <li class=""><a href="javascript:void(0);" id="btnMyan" class="dropdown-item"><img src="{{asset('assets/images/icons/flag-my.png')}}" class="pe-2" width="25" height="20" alt="" srcset="">မြန်မာ</a></li>
                    <li class=""><a href="javascript:void(0);" id="btnEng" class="dropdown-item"><img src="{{asset('assets/images/icons/flag-en.png')}}" class="pe-2" width="25" height="20" alt="" srcset="">English</a></li>
                </ul>
            </li>
        </ul>
    </div>

    <div class="border-top border-bottom autohide">
        <div class="container-lg d-flex justify-content-between align-items-center w-100">
            <a href='{{route("$lang.home")}}' class="navbar-brand d-flex aligin-items-center">
                <div class="logo px-5">
                    <h4>LGN</h4>
                </div>
                <div class="ms-1 mt-auto">
                    <strong class="ps-1 m-0">Loyal</strong>
                    <strong class="border-top border-end border-2 border-primary rounded-pill px-2 m-0">Growth</strong>
                </div>
            </a>

            <div id="" class="collapse navbar-collapse d-none d-lg-flex">
                <form name="searchbar" class="mx-auto w-50">
                    <div class="input-group search">
                        <input type="search" class="form-control rounded-pill px-4" placeholder="@lang('labels.search')" aria-label="Search">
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
                        @if(Auth::user())
                        <a href="javascript:void(0)" id="userDropdown" class="text-decoration-none fw-bold py-3" role="button">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu mt-3" aria-labelledby="userDropdown">
                            <li><a href="{{route('profile.edit')}}" class="dropdown-item">@lang('buttons.profile')</a></li>
                            <li><a href="javascript:void(0)" class="dropdown-item">@lang('buttons.checkout')</a></li>
                            <li><a href="javascript:void(0)" class="dropdown-item">@lang('buttons.wishlist')</a></li>
                            <li>
                                <form action="{{route('logout')}}" method="post">
                                    @csrf
                                    <a href="{{route('logout')}}" class="dropdown-item"
                                        onclick="event.preventDefault();
                                this.closest('form').submit();
                                setTimeout(function(){window.location.reload();},1500);">@lang('buttons.logout')</a>
                                </form>
                            </li>
                        </ul>
                        @else
                        <a href="javascript:void(0)" id="userDropdown" class="text-decoration-none" role="button" title="login" data-bs-toggle="modal" data-bs-target="#authModal">
                            <i class="fas fa-user-cog fa-lg"></i>
                        </a>
                        @endif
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
                <small>@lang('buttons.category')</small>
                <span class="float-end d-lg-none"><i class="fa-solid fa-angle-down"></i></span>
            </a>

            <ul class="dropdown-menu w-100 mt-md-2">

                @foreach($categories as $category)
                @include('includes.lists._category',['category' => $category])
                @endforeach

            </ul>
        </div>
        <div id="navbarContent" class="collapse navbar-collapse">

            @include('layouts._sidebar')
         
            <ul class="navbar-nav text-nowrap  border-start ps-3">
                <li class="nav-item px-lg-3 my-2"><a href='{{route("$lang.home")}}' class='nav-link text-uppercase py-lg-0 {{request()->routeIs("$lang.home")?'active':''}}'><span class="d-inline d-lg-none mx-2"><i class="fas fa-home"></i></span>@lang('buttons.home')</a></li>
                <li class="nav-item px-lg-3 my-2"><a href='{{route("$lang.products.index")}}' class='nav-link text-uppercase py-lg-0 {{ request()->is("$lang/products*") || request()->is("$lang/collections*") || request()->is("$lang/categories*") ? 'active' : '' }} '><span class="d-inline d-lg-none mx-2"><i class="fas fa-store"></i></span>@lang('buttons.shop')</a></li>
                <li class="nav-item px-lg-3 my-2"><a href='{{route("$lang.blogs.index")}}' class='nav-link text-uppercase py-lg-0 {{request()->routeIs("$lang.blogs*") ? 'active' : '' }}'><span class="d-inline d-lg-none mx-2"><i class="fab fa-blogger"></i></span>@lang('buttons.blog')</a></li>
                <li class="nav-item px-lg-3 my-2"><a href='{{route("$locale.contact")}}' class='nav-link text-uppercase py-lg-0 {{request()->routeIs("$lang.contact")?'active':''}}'><span class="d-inline d-lg-none mx-2"><i class="fas fa-location-arrow"></i></span>@lang('buttons.contact')</a></li>
                <li class="nav-item px-lg-3 my-2"><a href='{{route("$locale.aboutus")}}' class='nav-link text-uppercase py-0 {{request()->routeIs("$lang.aboutus")?'active':''}}'><span class="d-inline d-lg-none mx-2"><i class="fas fa-info-circle"></i></span>@lang('buttons.aboutus')</a></li>
            </ul>
            <div class="d-lg-none d-block call-support">routeI
                <p class="text-center "> <img src="{{asset('assets/images/icons/call-support.png')}}" width="30px" height="30px" alt="" srcset=""> : +95 9256557395</p>
            </div>

        </div>
    </div>

</nav>