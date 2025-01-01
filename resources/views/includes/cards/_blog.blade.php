<div class="row card-blog shadow-sm pb-3 m-0 mb-5">
    <div class="col-md-4 wrapper-img p-0">

        @switch($blog->medias->first()->media_type)
        @case(0)
        <img src="{{asset($blog->medias->first()->media_url) ?? asset('assets/images/icons/loading.gif')}}" class="card-img-top border h-100" alt="blog image">
        @break
        @case(1)
        <video src="{{asset($blog->medias->first()->media_url) ?? asset('assets/images/icons/loading.gif')}}" class="border bg-secondary w-100 h-100" controls ></video>
        @break
        @default
        <div class="ratio ratio-16x9 w-100 h-100">
            <iframe src="{{asset($blog->medias->first()->media_url) ?? asset('assets/images/icons/loading.gif')}}" class="w-100 h-100" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        @endswitch

    </div>

    <div class="col-md-8 px-4 ps-lg-5">
        <strong class="fs-5">{{$blog->title}}</strong>
        <small class="d-block"><i>by {{$blog->author->name}} / {{$blog->created_at->format('d-m-Y')}}</i></small>
        <p>{{$blog->description}}</p>
        <a href='{{route("$lang.blogs.detail",['id' => $blog->id])}}' class="btn btn-dark rouded">Read More</a>
    </div>
</div>