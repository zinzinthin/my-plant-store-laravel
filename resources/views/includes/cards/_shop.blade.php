<a href='{{route("products.detail",["id" => $product->id])}}' class="text-decoration-none shop-detail">
    <div class="card card-plant shadow-sm my-3">
        <div class="position-relative">
            <div class="card-image">
                <img src="{{$product->images[0]->image_url ?? asset('images/icons/loading.gif')}}" class="card-img-top h-100" alt="annual plant">
            </div>
            <span class="position-absolute top-0 start-0 bg-dark text-white m-3 px-2 py-1 d-none">-10%</span>
            <div class="card-icon-bar bg-light text-dark text-center position-absolute bottom-0 start-0 py-2">
 
                <span class="btn border border-success px-2 py-1 mx-3" data-bs-toggle="tooltip" data-bs-placement="top" title="in stock">{{$product->in_stock}}</span>
                
                <a href="" class="btn" data-bs-toggle="tooltip" data-bs-placement="top" title="add to wishlist">
                    <i class="far fa-heart fa-lg"></i></a>
                <a href="" class="btn show-modal" data-bs-toggle="tooltip" data-bs-placement="top" title="quick view">
                    <i class="far fa-eye fa-lg"></i></a>

            </div>
        </div>
        <div class="card-body text-center">
            <p class="card-title">{{$product->name}}</p>
            <span class="dark-green fw-bold"> 10000 MMK </span>
            <small class="text-decoration-line-through text-muted fw-small fw-light px-2">{{$product->price}}MMK</small>
        </div>
    </div>
</a>