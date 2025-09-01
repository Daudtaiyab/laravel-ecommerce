@extends('app')
@section('content')
    {{-- @php
        dd($cart);
    @endphp --}}
    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Cart</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Cart</li>
        </ol>
    </div>
    <!-- Single Page Header End -->


    <!-- Cart Page Start -->
    <div class="container-fluid py-5">
        <div class="container py-5 cart-container">
            @if ($cart->count() > 0)
                <div class="table-responsive position-relative">
                    <div class="loader-container">
                        <div class="loader"></div>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Products</th>
                                <th scope="col">Name</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Total</th>
                                <th scope="col">Handle</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cart as $item)
                                <tr>
                                    <th scope="row">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset($item->product->image) }}"
                                                class="img-fluid me-5 rounded-circle" style="width: 80px; height: 80px;"
                                                alt="">
                                        </div>
                                    </th>
                                    <td>
                                        <p class="mb-0 mt-4">{{ $item->product->title }}</p>
                                    </td>
                                    <td>
                                        <p class="mb-0 mt-4">₹{{ $item->product->d_price }}</p>
                                    </td>
                                    <td data-pid="{{ $item->product_id }}">
                                        <div class="input-group quantity mt-4" style="width: 100px;">
                                            <div class="input-group-btn">
                                                <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                            <input type="text"
                                                class="form-control form-control-sm quantity-box text-center border-0"
                                                min="1" value="{{ $item->quantity }}">
                                            <div class="input-group-btn">
                                                <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="mb-0 mt-4 totalPrice">₹{{ $item->quantity * $item->product->d_price }}.00
                                        </p>
                                    </td>
                                    <td>
                                        <button class="btn btn-md removeCart rounded-circle bg-light border mt-4"
                                            data-pid="{{ $item->product_id }}">
                                            <i class="fa fa-times text-danger"></i>
                                        </button>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row g-4 justify-content-end">
                    <div class="col-8"></div>
                    <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                        <div class="bg-light rounded">
                            <div class="p-4">
                                <h1 class="display-6 mb-4">Cart <span class="fw-normal">Total</span></h1>
                                <div class="d-flex justify-content-between mb-4">
                                    <h5 class="mb-0 me-4">Subtotal:</h5>
                                    <p class="mb-0 grandtotal">₹{{ $grandTotal }}.00</p>
                                </div>
                                {{-- <div class="d-flex justify-content-between">
                                <h5 class="mb-0 me-4">Shipping</h5>
                                <div class="">
                                    <p class="mb-0">Flat rate: $3.00</p>
                                </div>
                            </div>
                            <p class="mb-0 text-end">Shipping to Ukraine.</p> --}}
                            </div>
                            <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                                <h5 class="mb-0 ps-4 me-4">Total</h5>
                                <p class="mb-0 pe-4 grandtotal">₹{{ $grandTotal }}.00</p>
                            </div>
                            <a href="{{ route('checkout') }}"
                                class="btn border-secondary rounded-pill px-4 py-3 text-primary text-uppercase mb-4 ms-4"
                                type="button">Proceed Checkout</a>
                        </div>
                    </div>
                </div>
            @else
                <p>No products in your cart. <a href="{{ route('shop') }}">Shop now</a></p>
            @endif
        </div>
    </div>
    <!-- Cart Page End -->
@endsection
@push('updateCart')
    <script>
        // $(document).on('change', '.quantity-box', function() {
        //     var thisChanged = $(this).val();
        //     alert(thisChanged);
        // })
        $(document).on('click', '.btn-plus, .btn-minus', function() {
            var thisClicked = $(this);
            var quantity = thisClicked.closest('td').find('.quantity-box').val();
            var pid = thisClicked.closest('td').data('pid');
            $('.loader-container').css('display', 'flex');

            if (quantity != 0) {
                $.ajax({
                    type: "GET",
                    url: "{{ route('update.cart') }}",
                    data: {
                        pid: pid,
                        quantity: quantity
                    },
                    success: function(response) {
                        $('.loader-container').css('display', 'none');
                        $('.grandtotal').text('₹' + response.grandTotal + '.00');
                        thisClicked.closest('tr').find('.totalPrice').text('₹' + response.totalValue +
                            '.00');
                    }
                });
            } else {
                $.ajax({
                    type: "GET",
                    url: "{{ route('delete.cart') }}",
                    data: {
                        pid: pid
                    },

                    success: function(response) {
                        $('.loader-container').css('display', 'none');
                        $('.grandtotal').text('₹' + response.grandTotal + '.00');
                        thisClicked.closest('tr').find('.totalPrice').text('₹' + response.totalValue +
                            '.00');
                        thisClicked.closest('tr').remove();
                        $('.cartCount').text(response.count);
                        if (response.empty) {
                            $('.cart-container').html(response.empty +
                                '<a href="{{ route('shop') }}"> Shop Now</a>');
                        }
                    }
                });
            }
        })
        $(document).on('click', '.removeCart', function() {
            var thisClicked = $(this);
            var pid = thisClicked.data('pid');
            $.ajax({
                type: "GET",
                url: "{{ route('delete.cart') }}",
                data: {
                    pid: pid
                },

                success: function(response) {
                    $('.loader-container').css('display', 'none');
                    $('.grandtotal').text('₹' + response.grandTotal + '.00');
                    thisClicked.closest('tr').find('.totalPrice').text('₹' + response.totalValue +
                        '.00');
                    thisClicked.closest('tr').remove();
                    $('.cartCount').text(response.count);
                    if (response.empty) {
                        $('.cart-container').html(response.empty +
                            '<a href="{{ route('shop') }}"> Shop Now</a>');
                    }
                }
            });
        })
    </script>
@endpush
