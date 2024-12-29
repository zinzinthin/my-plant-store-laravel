<div class="section-header">
    <h1>@lang('titles.todaydeal')</h1>
    <span class="underline"></span>
</div>
<div id="carouselToday" class="carousel carousel-plant carousel-dark">
    <div class="carousel-inner">

        @foreach($discountproducts as $product)
        @if($product->hasDiscount())
        <div class="carousel-item @if($loop->first) active @endif)">
            @include('includes.cards._plant')
        </div>
        @endif
        @endforeach

    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselToday" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselToday" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>