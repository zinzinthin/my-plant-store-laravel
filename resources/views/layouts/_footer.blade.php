<footer class="overflow-hidden border-top pt-5">
    <div class="container-lg">
        <div class="row row-cols-1 row-cols-lg-3 g-3 g-lg-0">

            <!-- logo -->
            <div class="col d-none d-lg-block">
                <a href='{{route("$lang.home")}}' class="navbar-brand d-flex aligin-items-center mt-0">
                    <div class="logo px-5">
                        <h4>LGN</h4>
                    </div>
                    <div class="ms-1 mt-auto">
                        <strong class="ps-1 m-0">Loyal</strong>
                        <strong class="border-top border-end border-2 border-primary rounded-pill px-2 m-0">Growth</strong>
                    </div>
                </a>
                <div class="py-3 w-75" style="letter-spacing: 1px;">
                    Discover the Joy of Gardening with Our Wide Selection of Plants and Expert Tips
                </div>
            </div>

            <div class="col">
                <div class="ps-lg-3">
                    <a id="btnVisit" href="javascript:void(0)" class="d-block d-lg-inline-block text-decoration-none text-dark fw-bold fs-4">
                        Visit Us
                        <span class="float-end d-lg-none"><i class="fa fa-caret-down" aria-hidden="true"></i></span>
                        <div class="d-none d-lg-block mx-auto underline"></div>
                    </a>
                </div>
                <ul id="contentVisit" class="nav d-lg-inline-block flex-column text-start py-4">
                    <li class="nav-item"><a href="javascript:void(0)" class="nav-link d-flex"><strong class="pe-3">Street</strong><span class="ps-3"> : Main Rd,</span></a></li>
                    <li class="nav-item"><a href="javascript:void(0)" class="nav-link d-flex"><strong class="pe-3">City</strong><span class="ps-3"> : Thaton</span></a></li>
                    <li class="nav-item"><a href="javascript:void(0)" class="nav-link d-flex"><strong class="pe-3">State</strong><span class="ps-3"> : Mon</span></a></li>
                    <li class="nav-item"><a href="javascript:void(0)" class="nav-link d-flex"><strong class="pe-3">Working Time</strong><span class="ps-3"> : 9AM - 5PM</span></a></li>
                </ul>
            </div>

            <div class="col">
                <div class="ps-lg-3">
                    <a href="javascript:void(0)" id="btnContact" class="d-block d-lg-inline-block text-decoration-none text-dark fw-bold fs-4" role="button">
                        Contact Us
                        <span class="float-end d-lg-none"><i class="fa fa-caret-down" aria-hidden="true"></i></span>
                        <div class="d-none d-lg-block mx-auto underline "></div>
                    </a>
                </div>
                <ul id="contentContact" class="nav d-lg-inline-block flex-column text-start py-4">
                    <li class="nav-item"><a href='tel:09 123456789' class="nav-link"><i class="fa-solid fa-phone"></i><span class="ps-3">09 123456789</span></a></li>
                    <li class="nav-item"><a href="mailto:example@gmail.com" class="nav-link"><i class="fa-solid fa-envelope"></i><span class="ps-3">example@gmail.com</span></a></li>
                    <li class="nav-item"><a href="tg://resolve?domain=@ztz002" class="nav-link"><i class="fa-brands fa-telegram"></i><span class="ps-3">+95 9123456789</span></a></li>
                    <li class="nav-item"><a href="https://maps.app.goo.gl/ZKM5AePKwBZJwu5Y6" target="_blank" class="nav-link"><i class="fa-solid fa-map-location-dot"></i><span class="ps-3">@lang('buttons.sitemap')</span></a></li>
                </ul>
            </div>


        </div>
        <!-- CHAT SUPPORT -->
        <script src="https://static.elfsight.com/platform/platform.js" async></script>
        <div class="elfsight-app-cee938fe-5bd8-4088-b176-224f98019050" data-elfsight-app-lazy></div>
        <!-- END CHAT SUPPORT -->

        <div class="d-flex justify-content-between align-item-center py-3">
            <div class="d-none d-md-block">
                <p>{{date("Y")}} &#169; loyalgrowthnursery</p>
            </div>
            <div class="d-flex align-items-center">
                <span class="pe-3">Follow Us : </span>
                <div class="social-icon ps-3">
                    <a href="javascript:void(0)" class="btn rounded-circle px-3 mx-1"><i class="fab fa-facebook-f"></i></a>
                    <a href="javascript:void(0)" class="btn rounded-circle mx-1"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

        </div>
    </div>

</footer>