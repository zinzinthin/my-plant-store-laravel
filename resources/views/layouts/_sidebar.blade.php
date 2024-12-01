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