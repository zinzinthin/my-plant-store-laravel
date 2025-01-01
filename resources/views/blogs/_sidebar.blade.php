<div class="sidebar-blog m-lg-5 mt-lg-0 w-100">
    <div class="card border-0 pb-5">
        <h5 class="shadow-sm p-3">FILTERS</h5>
        <ul class="nav flex-column p-3">
            @foreach($collections as $collection)
            <li class="nav-item">
                <a href='{{route("$lang.blogs.show",['collection' => $collection])}}' class="nav-link">
                    <strong>{{$collection->name}}</strong>
                </a>
            </li>
            @endforeach

            <li class="nav-item">
                <a href='{{route("$lang.blogs.mediatype.show")}}' class="nav-link">
                    <strong>Video</strong>
                </a>
            </li>

        </ul>
    </div>
    <div class="card border-0 pb-5">
        <h5 class="shadow-sm p-3">POPULAR POSTS</h5>
        <div class="recent-post p-3">

            @foreach($recentposts as $blog)
            <a href='{{route("$lang.blogs.detail",['id' => $blog->id])}}' class="d-block border text-decoration-none w-100 my-3" style="background:#f1f1f1;">
                <div class="d-flex align-items-center w-100">
                    <img src="{{asset($blog->getMedia()) ?? asset('assets/images/icons/loading.gif')}}" class="img-fluid rounded-start w-25" alt="" style="height:80px">
                    <div class="px-3 w-75">
                        <strong class="d-block text-muted text-nowrap overflow-hidden">{{$blog->title}}</strong>
                        <small class="d-block text-success"><i>by {{$blog->author->name}} / {{$blog->created_at->format('d-m-Y')}}</i></small>
                    </div>
                </div>
            </a>
            @endforeach

        </div>
    </div>
</div>