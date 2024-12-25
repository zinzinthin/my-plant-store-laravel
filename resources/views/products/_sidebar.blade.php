<!-- custom search -->
<div class="card">
    <h5 class="card-header p-3">FILTERS</h5>
    <form class="m-4" action="" method="">

        <h6 class="d-inline text-decoration-underline">SUB-CATEGORIES</h6>
        <div class="my-3">
            @foreach($subcategories as $subcategorie)
            <div class="form-check custom">
                <input type="checkbox" name="" id="" class="form-check-input" value="">
                <label class="form-check-label" for="">
                    {{$subcategorie->name}}
                </label>
            </div>
            @endforeach

        </div>

        <h6 class="d-inline text-decoration-underline">LIFESPAN</h6>
        <div class="my-3">
            @foreach($lifespans as $lifespan)
            <div class="form-check custom">
                <input class="form-check-input" type="radio" name="radio-lifespan" id="">
                <label class="form-check-label" for="">
                    {{$lifespan->duration}}
                </label>
            </div>
            @endforeach

        </div>

        <h6 class="d-inline text-decoration-underline">SIZE</h6>
        <div class="my-3">
            @foreach($sizes as $size)
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="sm-size" value="option1">
                <label class="form-check-label" for="sm-size">{{$size->size}}</label>
            </div>
            @endforeach
        </div>
        <input type="submit" class="btn btn-custom-green mt-3 w-100" value="SEARCH">
    </form>
</div>

<!-- categories and top related products -->
<div class="sidebar-shop mt-5">
    <div class="card border-0 pb-5">
        <h5 class="shadow-sm p-3">CATEGORIES</h5>
        <ul class="nav flex-column">
            @foreach($planttypes as $type)
            <li class="nav-item">
                <a href="{{ route('products.type.show',['type' => $type] ) }}" class="nav-link">
                    <strong class="text-capitalize"> {{str_replace('_',' ',$type->name)}}</strong>
                    <span class="badge rounded-pill bg-info text-white float-end p-2">{{$type->countProducts()}}</span>
                </a>
            </li>
            @endforeach
        </ul>
    </div>
    <div class="card border-0 pb-5">
        <h5 class="text-uppercase shadow-sm p-3">Trending Now</h5>
        <div class="related-product p-3">
            <div class="d-flex align-items-center w-100 my-3">
                <img src="assets/images/flower.jpg" class="img-fluid rounded-start w-25 h-100" alt="">
                <div class="px-3 ">
                    <a href="javascript:void(0)" class="text-decoration-none text-dark fw-bold d-block">Outdoor flowers</a>
                    <small class="text-decoration-line-through">MMK 5000</small><span class="px-2">MMK 4500</span>
                </div>
            </div>
            <div class="d-flex align-items-center w-100 my-3">
                <img src="assets/images/flower.jpg" class="img-fluid rounded-start w-25 h-100" alt="">
                <div class="px-3 ">
                    <a href="javascript:void(0)" class="text-decoration-none text-dark fw-bold d-block">Outdoor flowers</a>
                    <small class="text-decoration-line-through">MMK 5000</small><span class="px-2">MMK 4500</span>
                </div>
            </div>
            <div class="d-flex align-items-center w-100 my-3">
                <img src="assets/images/flower.jpg" class="img-fluid rounded-start w-25 h-100" alt="">
                <div class="px-3 ">
                    <a href="javascript:void(0)" class="text-decoration-none text-dark fw-bold d-block">Outdoor flowers</a>
                    <small class="text-decoration-line-through">MMK 5000</small><span class="px-2">MMK 4500</span>
                </div>
            </div>
        </div>
    </div>
</div>