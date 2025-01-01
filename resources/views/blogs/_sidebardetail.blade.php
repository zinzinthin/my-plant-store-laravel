<div class="sidebar-blog mb-lg-5 bg-danger">
    <div class="card border-0 pb-5">
        <h5 class="shadow-sm p-3">AUTHOR</h5>
        <div class="text-center p-3 mt-3">
            <img src="{{asset($blog->author->profile_url) ?? asset('assets/images/icons/loading.gif')}}" class="img-fluid border" width="250px" height="250px" alt="author profile">
            <p class="pt-3"><strong>{{$blog->author->name}}</strong></p>
            <span>
                {{$blog->author->bio ?? " Let's grow together and cultivate a greener world!"}}
            </span>
        </div>
    </div>
    <div class="card border-0 pb-5">
        <h5 class="shadow-sm p-3">AUTHOR'S POSTS</h5>
        <div class="recent-post p-3">

            @foreach($blog->getAuthorPosts($blog->author_id) as $blog)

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