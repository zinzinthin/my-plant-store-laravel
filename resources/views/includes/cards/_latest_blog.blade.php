<div class="carousel-item @if($loop->first) active @endif">
    <div class="card card-blog">
        <div class="h-50">
            @switch($blog->medias->first()->media_type)
            @case(0)
            <img src="{{asset($blog->medias->first()->media_url) ?? asset('assets/images/icons/loading.gif')}}" class="card-img-top border h-100" alt="blog image">
            @break
            @case(1)
            <video src="{{asset($blog->medias->first()->media_url) ?? asset('assets/images/icons/loading.gif')}}" class="border bg-secondary w-100 h-100" controls></video>
            @break
            @default
            <div class="ratio ratio-16x9 w-100 h-100">
                <iframe src="{{asset($blog->medias->first()->media_url) ?? asset('assets/images/icons/loading.gif')}}" class="w-100 h-100" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
            @endswitch
        </div>

        <div class="card-body h-50">
            <a href='{{route("$lang.blogs.detail",['id' => $blog->id])}}' class="text-nowrap overflow-hidden text-decoration-none text-dark fw-bolder">
                {{$blog->title}}
            </a>
            <small class="card-subtitle d-block"><i>by {{ $blog->author->name }}/ {{$blog->created_at->format('d-m-Y')}}</i></small>
            <p> {{$blog->description}} </p>
        </div>

        <div class="card-footer">
            <a href='{{route("$lang.blogs.detail",['id' => $blog->id])}}' class="card-link text-dark"><small>@lang('buttons.continuereading')</small></a>
            <a href='{{route("$lang.blogs.detail",['id' => $blog->id])}}' class="card-link text-decoration-none dark-green float-end">
                <i class="far fa-comment"></i>
                <span class="px-1 text-dark">5</span>
            </a>
        </div>
    </div>
</div>