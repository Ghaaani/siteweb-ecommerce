@extends('client.layouts.app')

@section('title', $product->name)
@section('meta', \Illuminate\Support\Str::limit(strip_tags($product->description), 150) ?: 'Product details')

@section('content')

        <!-- Start page content -->
        <div id="page-content" class="page-wrapper">
            <div class="single-product-area ecom-section">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="single-product-img">
                                @php
                                    $mainImage = $product->image ? asset('storage/images/product/'.$product->image) : asset('client/img/product/1.jpg');
                                    $mainDims = ($product->image && is_file(public_path('storage/images/product/'.$product->image))) ? getimagesize(public_path('storage/images/product/'.$product->image)) : null;
                                    $inWishlist = in_array($product->id, (array) session('wishlist', []));
                                @endphp
                                <img src="{{ $mainImage }}" alt="{{ $product->name }}"
                                    @if($mainDims) width="{{ $mainDims[0] }}" height="{{ $mainDims[1] }}" @endif
                                    fetchpriority="high" decoding="async">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="single-product-content">
                                <p class="ecom-product-cat"><a href="/shop?category={{ $product->category_id }}">{{ optional($product->category)->name ?? 'All products' }}</a></p>
                                <h1>{{ $product->name }}</h1>
                                <p class="ecom-product-price">${{ number_format($product->price, 2) }}</p>
                                <p class="ecom-product-lead">{{ $product->description }}</p>

                                <div class="ecom-buy-row">
                                    <div class="ecom-qty-field">
                                        <label for="product-qty">Quantity</label>
                                        <div class="ecom-stepper">
                                            <button type="button" onclick="ecomChangeQty(-1)" aria-label="Decrease quantity">−</button>
                                            <input type="number" id="product-qty" value="1" min="1" max="99" inputmode="numeric">
                                            <button type="button" onclick="ecomChangeQty(1)" aria-label="Increase quantity">+</button>
                                        </div>
                                    </div>
                                    <button type="button" class="ecom-btn-add ecom-btn-lg" id="product-add" onclick="ecomAddQtyToCart()">
                                        <i class="zmdi zmdi-shopping-cart-plus" aria-hidden="true"></i> Add to cart
                                    </button>
                                    <button type="button" class="ecom-wish ecom-wish--inline {{ $inWishlist ? 'is-active' : '' }}" data-product-id="{{ $product->id }}" onclick="ecomToggleWishlist({{ $product->id }}, this)" aria-label="Save {{ $product->name }} to your wish list" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}">
                                        <i class="zmdi {{ $inWishlist ? 'zmdi-favorite' : 'zmdi-favorite-outline' }}" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <button type="button" class="ecom-text-btn" onclick="ecomBuyQtyNow()">Buy now and go to checkout <span aria-hidden="true">→</span></button>

                                <ul class="list-unstyled ecom-product-meta">
                                    <li><i class="zmdi zmdi-check" aria-hidden="true"></i> Free delivery on every order</li>
                                    <li><i class="zmdi zmdi-check" aria-hidden="true"></i> Pay by card or PayPal (simulated in this demo)</li>
                                    <li class="ecom-sku">SKU {{ $product->SKU }}</li>
                                </ul>

                                <div class="social-sharing mt-30">
                                    <h2 class="ecom-share-title">Share this product</h2>
                                    <ul class="social-icons clearfix">
                                        <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="zmdi zmdi-facebook" aria-hidden="true"></i></a></li>
                                        <li><a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($product->name) }}" target="_blank" rel="noopener" aria-label="Share on X"><i class="zmdi zmdi-twitter" aria-hidden="true"></i></a></li>
                                        <li><a href="https://pinterest.com/pin/create/button/?url={{ urlencode(url()->current()) }}&description={{ urlencode($product->name) }}" target="_blank" rel="noopener" aria-label="Share on Pinterest"><i class="zmdi zmdi-pinterest" aria-hidden="true"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($related->count())
            <section class="ecom-section ecom-section--tint" aria-labelledby="related-title">
                <div class="container">
                    <div class="ecom-section-head">
                        <h2 id="related-title">You may also like</h2>
                        <a href="/shop?category={{ $product->category_id }}" class="ecom-hero-link">More from this category</a>
                    </div>
                    <div class="ecom-product-grid">
                        @foreach($related as $item)
                            @include('client.partials.product-card', ['product' => $item])
                        @endforeach
                    </div>
                </div>
            </section>
            @endif
        </div>
        <!-- End page content -->

<script>
    var productId = {{ $product->id }};

    function ecomReadQty() {
        var input = document.getElementById('product-qty');
        var value = Math.min(99, Math.max(1, parseInt(input.value, 10) || 1));
        input.value = value;
        return value;
    }

    function ecomChangeQty(step) {
        var input = document.getElementById('product-qty');
        input.value = Math.min(99, Math.max(1, (parseInt(input.value, 10) || 1) + step));
    }

    function ecomAddQtyToCart() {
        ecomAddToCart(productId, null, ecomReadQty());
    }

    function ecomBuyQtyNow() {
        ecomAddToCart(productId, function () { window.location.href = '/checkout'; }, ecomReadQty());
    }

    document.getElementById('product-qty').addEventListener('change', ecomReadQty);
</script>

@endsection
