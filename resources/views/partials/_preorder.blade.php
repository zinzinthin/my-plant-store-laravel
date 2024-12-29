<div class="section-header">
    <h1>@lang('titles.preorder')</h1>
    <span class="underline"></span>
</div>

<div id="carouselPreOrder" class="carousel carousel-plant carousel-dark">
    <div class="carousel-inner">

        @foreach($preorderproducts as $product)
        <div class="carousel-item @if($loop->first) active @endif">
            @include('includes.cards._plant')
        </div>
        @endforeach

    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselPreOrder" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselPreOrder" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>