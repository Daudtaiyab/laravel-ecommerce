@extends('app')
@section('content')
    {{-- @php
        dd(Auth::user());
    @endphp --}}
    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Shop</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Shop</li>
        </ol>
    </div>
    <!-- Single Page Header End -->


    <!-- Fruits Shop Start-->
    <div class="container-fluid fruite py-5">
        <div class="container py-5">
            <h1 class="mb-4">Fresh fruits shop</h1>
            <div class="row g-4">
                <div class="col-lg-12">
                    <div class="row g-4">
                        <div class="col-xl-3">
                            <div class="input-group w-100 mx-auto d-flex">
                                <input type="search" class="form-control p-3" placeholder="keywords"
                                    aria-describedby="search-icon-1">
                                <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                            </div>
                        </div>
                        <div class="col-6"></div>
                        <div class="col-xl-3">
                            <div class="bg-light ps-3 py-3 rounded d-flex justify-content-between mb-4">
                                <label for="fruits">Default Sorting:</label>
                                <select id="fruits" name="fruitlist" class="border-0 form-select-sm bg-light me-3"
                                    form="fruitform">
                                    <option value="volvo">Nothing</option>
                                    <option value="saab">Popularity</option>
                                    <option value="opel">Organic</option>
                                    <option value="audi">Fantastic</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-3">
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <h4 class="mb-2">Price</h4>
                                        <input type="range" class="form-range w-100" id="rangeInput" name="rangeInput"
                                            min="0" max="5000" value="0"
                                            oninput="amount.value=rangeInput.value">
                                        ₹<output id="amount" name="amount" min-velue="0" max-value="5000"
                                            for="rangeInput">0</output>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <h4>Categories</h4>
                                        @foreach ($category as $cat)
                                            <div class="mb-2">
                                                <input type="checkbox" class="me-2 category-check"
                                                    id="cat{{ $cat->id }}" name="category[]"
                                                    value="{{ $cat->id }}">
                                                <label for="cat{{ $cat->id }}">
                                                    {{ $cat->name }}
                                                </label>
                                                <span class="text-muted">({{ $cat->products_count }})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <h4>Subcategories</h4>
                                        @foreach ($subcategory as $sub)
                                            <div class="mb-2">
                                                <input type="checkbox" class="me-2 subcategory-check"
                                                    id="sub{{ $sub->id }}" name="subcategory[]"
                                                    value="{{ $sub->id }}">
                                                <label for="sub{{ $sub->id }}">
                                                    {{ $sub->name }}
                                                </label>
                                                <span class="text-muted">({{ $sub->products_count }})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-9">
                            <div class="products-div">
                                @include('shopproduct')
                                {{-- <div class="col-12">
                                    <div class="pagination d-flex justify-content-center mt-5">

                                        @if ($products->onFirstPage())
                                            <a href="javascript:void(0);" class="disabled rounded">&laquo;</a>
                                        @else
                                            <a href="{{ $products->previousPageUrl() }}" class="rounded">&laquo;</a>
                                        @endif


                                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                            @if ($page == $products->currentPage())
                                                <a href="javascript:void(0);"
                                                    class="active rounded">{{ $page }}</a>
                                            @else
                                                <a href="{{ $url }}" class="rounded">{{ $page }}</a>
                                            @endif
                                        @endforeach


                                        @if ($products->hasMorePages())
                                            <a href="{{ $products->nextPageUrl() }}" class="rounded">&raquo;</a>
                                        @else
                                            <a href="javascript:void(0);" class="disabled rounded">&raquo;</a>
                                        @endif
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Fruits Shop End-->
    @endsection

    @push('shopscript')
        <script>
            // $(document).on('click', 'input[name="subcategory"]', function() {
            //     var subcatid = $(this).val();
            //     $.ajax({
            //         type: "GET",
            //         url: "{{ url()->current() }}",
            //         data: {
            //             subcatid: subcatid
            //         },
            //         success: function(response) {
            //             $('.products-div').html(response);
            //         }
            //     });
            // })
            // $(document).on('click', '.category_id', function() {
            //     var catid = $(this).data('catid');
            //     // alert(catid);
            //     $.ajax({
            //         type: "GET",
            //         url: "{{ url()->current() }}",
            //         data: {
            //             catid: catid
            //         },
            //         success: function(response) {
            //             $('.products-div').html(response);
            //         }
            //     });
            // })

            function fetchProducts() {
                // Collect all selected categories
                var categories = [];
                $('input[name="category[]"]:checked').each(function() {
                    categories.push($(this).val());
                });
                console.log(categories);


                // Collect all selected subcategories
                var subcategories = [];
                $('input[name="subcategory[]"]:checked').each(function() {
                    subcategories.push($(this).val());
                });
                console.log(subcategories);
                var price = $('#rangeInput').val();
                // Send AJAX with both arrays
                $.ajax({
                    type: "GET",
                    url: "{{ url()->current() }}",
                    data: {
                        category: categories,
                        subcategory: subcategories,
                        price: price,
                    },
                    success: function(response) {
                        $('.products-div').html(response);
                    }
                });
            }

            // Trigger fetch when category or subcategory checkbox changes
            $(document).on('change', 'input[name="category[]"], input[name="subcategory[]"],#rangeInput', function() {
                fetchProducts();
            });
            $(document).on('click', '.cart-btn', function() {
                var productid = $(this).data('pid');
                $.ajax({
                    type: "GET",
                    url: "{{ route('addtocart') }}",
                    data: {
                        productid: productid
                    },
                    success: function(response) {
                        console.log(response);
                        $('.cartCount').html(response.cartCount);
                        Toastify({

                            text: response.msg,
                            style: {
                                background: response.background,
                            },
                            close: true,
                            duration: 3000
                        }).showToast();
                    }
                });
            })
        </script>
    @endpush
