<li class="dropend">
    @if($category->subcategories->isNotEmpty())
    <a href="javascript:void(0)"
        class="dropdown-item custom"
        role="button"
        data-bs-toggle="dropdown">
        <img src="{{asset($category->logo)}}" class="rounded-circle me-2" width="30" height="30" alt="logo" />{{$category->name}}
        <small><i class="fas fa-plus"></i></small>
    </a>
    <ul class="sub-categories w-100">
        @foreach($category->subcategories as $subcategory)
        @include('includes.lists._category',['category' => $subcategory])
        @endforeach
    </ul>
    @else
    <a class="dropdown-item" href='{{route("$lang.products.category.show",['category' => $category]) }}'>
        <img src="{{asset($category->logo)}}" class="rounded-circle me-2" width="30" height="30" alt="logo" />{{$category->name}}
    </a>
    @endif
</li>