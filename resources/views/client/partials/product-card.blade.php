@php
    $image = $product->image ? asset('storage/images/product/'.$product->image) : asset('client/img/product/1.jpg');
    // Only labels an admin chose; no badge is invented for the rest.
    $badge = ['Popular Product' => 'Popular', 'Best Seller' => 'Best seller'][$product->product_list] ?? null;
    $heading = $heading ?? 'h3';
    $dimensions = null;
    if ($product->image && is_file(public_path('storage/images/product/'.$product->image))) {
        $dimensions = getimagesize(public_path('storage/images/product/'.$product->image));
    }
@endphp
<article class="product-item ecom-product-card">
    <div class="product-img">
        <img src="{{ $image }}" alt=""
            @if($dimensions) width="{{ $dimensions[0] }}" height="{{ $dimensions[1] }}" @endif
            loading="lazy" decoding="async">
        @if($badge)
            <span class="ecom-badge">{{ $badge }}</span>
        @endif
        @php $saved = in_array($product->id, (array) session('wishlist', [])); @endphp
        <button type="button" class="ecom-wish {{ $saved ? 'is-active' : '' }}" data-product-id="{{ $product->id }}" onclick="ecomToggleWishlist({{ $product->id }}, this)" aria-label="Save {{ $product->name }} to your wish list" aria-pressed="{{ $saved ? 'true' : 'false' }}">
            <i class="zmdi {{ $saved ? 'zmdi-favorite' : 'zmdi-favorite-outline' }}" aria-hidden="true"></i>
        </button>
    </div>
    <div class="product-info">
        <{{ $heading }} class="product-title">
            <a href="/single_product/{{ $product->id }}">{{ $product->name }}</a>
        </{{ $heading }}>
        <p class="pro-price">${{ number_format($product->price, 2) }}</p>
        <p class="ecom-product-desc">{{ \Illuminate\Support\Str::limit($product->description, 70) }}</p>
        <div class="ecom-card-actions">
            <button type="button" class="ecom-btn-add" onclick="ecomAddToCart({{ $product->id }})" aria-label="Add {{ $product->name }} to cart">
                <i class="zmdi zmdi-shopping-cart-plus" aria-hidden="true"></i> Add to cart
            </button>
        </div>
    </div>
</article>
