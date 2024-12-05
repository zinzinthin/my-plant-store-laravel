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
            <a href="javascript:void(0)" id="languageDropdown" class="text-decoration-none" role="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-language fa-xl"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                <li class=""><a href="javascript:void(0)" class="dropdown-item"><img src="{{asset('assets/images/icons/flag-my.png')}}" class="pe-2" width="25" height="20" alt="" srcset="">Myanmar</a></li>
                <li class=""><a href="javascript:void(0)" class="dropdown-item"><img src="{{asset('assets/images/icons/flag-en.png')}}" class="pe-2" width="25" height="20" alt="" srcset="">English</a></li>
            </ul>
        </div>


        <a href="javascript:void(0)" class="text-decoration-none mx-3" title="Notification">
            <i class="fas fa-bell fa-lg"></i>
            <span class="badge bg-danger rounded-circle translate-middle">5</span>
        </a>

        <div class="dropdown">
            <a href="javascript:void(0)" id="userDropdown" class="text-decoration-none" role="button" title="Account" data-bs-toggle="modal" data-bs-target="#loginModal">
                <i class="fas fa-user-cog fa-lg"></i>
            </a>
            <ul class="dropdown-menu d-none" aria-labelledby="userDropdown">
                <li><a href="layouts/auth/login.php" class="dropdown-item">Profile</a></li>
                <li><a href="javascript:void(0)" class="dropdown-item">Checkout</a></li>
                <li><a href="javascript:void(0)" class="dropdown-item">Wishlist</a></li>
            </ul>
        </div>
    </div>

</div>