<div class="container-lg py-5">

    <div class="section-header ">
        <h1>@lang('titles.latestpost')</h1>
        <span class="underline"></span>
    </div>

    <div id="carouselLatestBlog" class="carousel carousel-blog carousel-dark">
        <div class="carousel-inner">
            @foreach($latestblogs as $blog)
                @include('includes.cards._latest_blog')
            @endforeach
        </div>
        <button class="carousel-control-prev custom-control-pre" type="button" data-bs-target="#carouselLatestBlog"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next custom-control-next" type="button" data-bs-target="#carouselLatestBlog"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

</div>