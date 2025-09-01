<div class="row g-4 justify-content-center">
    @foreach ($products as $product)
        <div class="col-md-6 col-lg-6 col-xl-4">
            <div class="rounded position-relative fruite-item">
                <div class="fruite-img">
                    <img src="{{ $product->image }}" class="img-fluid w-100 rounded-top" alt="">
                </div>
                <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" style="top: 10px; left: 10px;">
                    {{ $product->subcategory->name }}</div>
                <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                    <h4>{{ $product->title }}</h4>
                    <p>{{ $product->description }}</p>
                    <div class="d-flex justify-content-between flex-lg-wrap">
                        <p class=" fs-5 fw-bold mb-0">
                            <span style="text-decoration: line-through black; color:grey">₹{{ $product->price }}</span>
                            - ₹{{ $product->d_price }}
                        </p>
                        <a href="{{ url('product/details/' . $product->slug) }}"
                            class="btn rounded-pill btn-warning px-3 mt-2 mb-2  w-100 d-block"><i
                                class="fa fa-eye me-2"></i> View
                            Product</a>
                        <a href="{{ Auth::user() && Auth::user()->role == 3 ? 'javascript:void' : route('user.login') }}"
                            class="btn cart-btn border border-secondary rounded-pill px-3 text-primary w-100 d-block"
                            data-pid="{{ $product->id }}"><i class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                            cart</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
