@extends('../layouts.app')

@section('title', 'Shop')

@section('content')
    <div class="container-lg mb-5">
        <div class="row my-3">
            <div class="col-lg-3 order-2 order-lg-1 custom-searchbar p-lg-0">
                @include('includes._sidebar_shop')
            </div>

            <div class="col-lg-9 order-1 order-lg-2">
                <!-- sorted by ... -->
                <div class="mx-md-3">
                    <div class="row selectbox-bar p-3 p-md-2">
                        <div class="col-lg-8 d-lg-flex align-items-center">
                            <label for="selectCategory" class="fw-bold ps-2">sorted by : </label>
                            <select id="selectCategory" class="form-select" aria-label="Default select example">
                                <option selected>newest</option>
                                <option value="1">price</option>
                                <option value="2">name</option>
                                <option value="3">latest</option>
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <p class="float-end pe-2 m-lg-2 my-0">showing 9 of 50 results</p>
                        </div>
                    </div>
                </div>

                <!-- show results -->
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-2 my-3">
                    @for ($i = 1; $i <= 9; $i++)
                        <div class="col">
                            @include('includes._card_shop')
                        </div>
                    @endfor

                </div>

                <div class="nav d-flex justify-content-center">
                    <ul class="pagination my-5">
                        <li class="page-item disabled">
                            <a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="javascript:void(0)">1</a></li>
                        <li class="page-item"><a class="page-link" href="javascript:void(0)">2</a></li>
                        <li class="page-item"><a class="page-link" href="javascript:void(0)">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="javascript:void(0)">Next</a>
                        </li>
                    </ul>
                </div>



            </div>

        </div>
    </div>
    <!-- start modal section -->
    @include('includes._modal_quickview')
    <!-- end modal section -->
@endsection
