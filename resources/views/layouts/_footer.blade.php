<footer class="border-top pt-5 overflow-hidden">
    <div class="container-lg">
        <div class="row d-flex align-items-center gy-3 gy-md-5">
            <div class="col-lg-3 ">
                <div class="wrapper-column">
                    <h5>@lang('titles.information')</h5>
                    <div class="underline"></div>
                    <ul class="nav flex-column text-center py-4">
                        <li class="nav-item"><a href="javascript:void(0)" class="nav-link" data-bs-toggle="modal" data-bs-target="#authModal">@lang('buttons.account')</a></li>
                        <li class="nav-item"><a href="javascript:void(0)" class="nav-link">@lang('buttons.checkout')</a></li>
                        <li class="nav-item"><a href="javascript:void(0)" class="nav-link">@lang('buttons.wishlist')</a></li>
                        <li class="nav-item"><a href="javascript:void(0)" class="nav-link">@lang('buttons.cart')</a></li>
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

                </div>

            </div>
            <div class="col-lg-3">
                <div class="wrapper-column">
                    <h5>@lang('titles.customerservice')</h5>
                    <div class="underline"></div>
                    <ul class="nav flex-column text-center py-4">
                        <li class="nav-item"><a href='{{route("$lang.contact")}}' class="nav-link">@lang('buttons.contactus')</a></li>
                        <li class="nav-item"><a href="javascript:void(0)" class="nav-link">@lang('buttons.feedback')</a></li>
                        <li class="nav-item"><a href="https://maps.app.goo.gl/ZKM5AePKwBZJwu5Y6" target="_blank" class="nav-link">@lang('buttons.sitemap')</a></li>
                        <li class="nav-item"><a href="javascript:void(0)" class="nav-link">@lang('buttons.help')</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
    <!-- CHAT SUPPORT -->
    <script src="https://static.elfsight.com/platform/platform.js" async></script>
    <div class="elfsight-app-cee938fe-5bd8-4088-b176-224f98019050" data-elfsight-app-lazy></div>

    <div class=" border-top py-3 text-center">
        Copyright © <?= date("Y"); ?> All Right Reserved.
    </div>
</footer>