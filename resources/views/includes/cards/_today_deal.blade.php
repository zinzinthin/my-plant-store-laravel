@foreach($products as $product)
<div class="carousel-item @if($loop->first) active @endif">
    <a href="" class="text-decoration-none">
        <div class="card card-plant shadow-sm">
            <div class="position-relative">
                <div class="card-image">
                    <img src="assets/images/flower.webp" class="card-img-top h-100" alt="flower1">
                </div>

                <span class="position-absolute top-0 start-0 bg-dark text-white m-3 px-2 py-1">-{{$product->discount->percentage}}%</span>
                <div class="card-icon-bar bg-light text-dark text-center position-absolute bottom-0 start-0 py-2">

                    <span class="btn border border-success px-2 py-1 mx-3" data-bs-toggle="tooltip" data-bs-placement="top" title="in stock">100</span>

                    <a href="javascript:void(0)" class="btn" data-bs-toggle="tooltip" data-bs-placement="top" title="add to wishlist"><i
                            class="far fa-heart fa-lg"></i></a>
                    <a href="home.php" class="btn show-modal" data-bs-toggle="tooltip" data-bs-placement="top" title="quick view"><i
                            class="far fa-eye fa-lg"></i></i></a>

                </div>
                <div class="card-icon-bar flex-column text-center shadow position-absolute bottom-0 end-0 m-2 px-2">

                    <div class="my-2">
                        <small class="fw-bold fs-6">3</small>
                        <small>Day</small>
                    </div>
                    <div class="my-2">
                        <small class="fw-bold fs-6">10</small>
                        <small>Hour</small>
                    </div>
                    <div class="my-2">
                        <small class="fw-bold fs-6">50</small>
                        <small>Min</small>
                    </div>
                    <div class="my-2">
                        <small class="fw-bold fs-6">03</small>
                        <small>Sec</small>
                    </div>

                </div>
            </div>
            <div class="card-body text-center">
                <p class="card-title">Anthurium</p>
                <span class="dark-green fw-bold"> 4500 MMK </span>
                <small class="text-decoration-line-through text-muted fw-small fw-light px-2">5000 MMK</small>
            </div>
        </div>
    </a>
</div>
@endforeach