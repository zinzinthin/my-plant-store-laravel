<div class="carousel-item active">
    <div class="card card-blog">
        <img src="{{asset('assets/images/eggplant.webp')}}" class="card-img-top h-50" alt="blog image">
        <div class="card-body">
            <a href="{{ route('blogs.detail',['id' => '2']) }}" class="card-title text-decoration-none text-dark fw-bolder fs-5">
                How to plant eggplants?
            </a>
            <small class="card-subtitle d-block"><i>by Author / 20 sep 2024</i></small>
            <p>
                Some quick example text to build on the card title and make up the bulk of the card's content.
                Some quick example text to build on the card title and make up the bulk of the card's content. Some quick example text to build on the card title and make up the bulk of the card's content.
                Some quick example text to build on the card title and make up the bulk of the card's content. Some quick example text to build on the card title and make up the bulk of the card's content.
                Some quick example text to build on the card title and make up the bulk of the card's content. Some quick example text to build on the card title and make up the bulk of the card's content.
                Some quick example text to build on the card title and make up the bulk of the card's content.
            </p>
        </div>

        <div class="card-footer">
            <a href="{{ route('blogs.detail',['id' => '2']) }}" class="card-link text-dark"><small>Continue Reading</small></a>
            <a href="{{ route('blogs.detail',['id' => '2']) }}" class="card-link text-decoration-none dark-green float-end">
                <i class="far fa-comment"></i>
                <span class="px-1 text-dark">5</span>
            </a>
        </div>
    </div>
</div>