<div class="d-block d-lg-none mx-3">
    <div class="py-4">
        <button type="button" class="btn-close float-end" aria-label="Close"></button>
    </div>

    <form name="searchbar" class="mx-auto w-100 mt-5">
       
            <input class="form-control rounded-pill" type="search" placeholder="@lang('labels.search')" aria-label="Search">
     
    </form>

    <div class="notibar d-flex justify-content-center mx-auto mt-4">

        <div class="dropdown mx-3">
            <a href="javascript:void(0)" id="languageDropdown" class="text-decoration-none" role="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-language fa-xl"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                <li class=""><a href="javascript:void(0);" id="btnMyanSidebar" class="dropdown-item"><img src="{{asset('assets/images/icons/flag-my.png')}}" class="pe-2" width="25" height="20" alt="" srcset="">မြန်မာ</a></li>
                <li class=""><a href="javascript:void(0);" id="btnEngSidebar" class="dropdown-item"><img src="{{asset('assets/images/icons/flag-en.png')}}" class="pe-2" width="25" height="20" alt="" srcset="">English</a></li>
            </ul>
        </div>


        <a href="javascript:void(0)" class="text-decoration-none mx-3" title="Notification">
            <i class="fas fa-bell fa-lg"></i>
            <span class="badge bg-danger rounded-circle translate-middle">5</span>
        </a>

        <div class="dropdown">
            @if(Auth::user())
            <a href="javascript:void(0)" id="userDropdown" class="text-decoration-none" role="button">
                {{Auth::user()->name}}
            </a>
            <ul class="dropdown-menu" aria-labelledby="userDropdown">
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