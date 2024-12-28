<div class="section-header p-3">
    <h1>New Arrivals</h1>
    <span class="underline"></span>
</div>

<ul id="newArivalTab" class="nav horizontal-scroll ms-lg-3" role="tablist">
    @foreach($types as $type)
    <li class="nav-item mx-lg-3" role="presentation">
        <a href="#{{preg_replace('/[^a-zA-Z]+/','',$type->name)}}" id="" class="nav-link text-uppercase text-nowrap @if($loop->first) active @endif" data-bs-toggle="tab" role="tab">{{str_replace('_',' ',$type->name)}}</a>
    </li>
    @endforeach
</ul>

<!-- Tab content -->
<div id="newArivalTabContent" class="tab-content">

    @foreach($types as $type)
    <div class="tab-pane fade @if($loop->first) show active @endif" id="{{preg_replace('/[^a-zA-Z]+/','',$type->name)}}" role="tabpanel">
        <div id="carousel{{$type->id}}" class="carousel carousel-plant carousel-dark">
            <div class="carousel-inner">

                @foreach($type->getProducts() as $chunk)
                <div class="carousel-item @if($loop->first) active @endif)">
                    @foreach($chunk as $product)
                    @include('includes.cards._plant',$product)
                    @endforeach
                </div>
                @endforeach

            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carousel{{$type->id}}" data-bs-slide="prev">
                <span class="btn btn-lg btn-outline-info" aria-hidden="true"><i class="fa-solid fa-chevron-left fa-lg"></i></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carousel{{$type->id}}" data-bs-slide="next">
                <span class="btn btn-lg btn-outline-info"><i class="fa-solid fa-chevron-right fa-lg"></i></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    @endforeach
</div>

</div>