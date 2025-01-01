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
        <h5 class="shadow-sm p-3 mb-4">CATEGORIES</h5>
        <ul class="nav flex-column">
            @foreach($planttypes as $type)
            <li class="nav-item mx-2">
                <a href='{{route("$lang.products.type.show",['type'=>$type])}}' class="nav-link">
                    <strong class="text-capitalize"> {{str_replace('_',' ',$type->name)}}</strong>
                    <span class="badge rounded-pill bg-info text-white float-end p-2">{{$type->countProducts()}}</span>
                </a>
            </li>
            @endforeach
        </ul>
    </div>
    <div class="card border-0 pb-5">
        <h5 class="text-uppercase shadow-sm p-3">Trending Now</h5>
        <div class="p-3">
            @foreach($trending as $product)
            <a href='{{route("$lang.products.detail",['id' => $product->id])}}' class="d-block border text-decoration-none w-100 my-3" style="background:#f1f1f1;">
                <div class="d-flex align-items-center w-100">
                    <img src="{{asset($product->images->first()->image_url) ?? asset('assets/images/icons/loading.gif')}}" class="img-fluid rounded-start w-25" alt="" style="height:80px">
                    <div class="px-3">
                        <strong class="d-block text-muted">{{$product->name}}</strong>
                        <small class="dark-green"> {{$product->getPrice()}} MMK</small>
                        <small class="text-decoration-line-through text-muted fw-small px-2 @if(!$product->hasDiscount()) d-none @endif">{{$product->price}} MMK</small>
                    </div>
                </div>
            </a>
            @endforeach

        </div>
    </div>
</div>