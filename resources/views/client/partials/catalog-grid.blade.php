<p class="ecom-count" id="showing-count" role="status">{{ $productss->count() }} {{ Str::plural('product', $productss->count()) }}</p>
<div class="ecom-product-grid" id="product-container">
    @forelse($productss as $product)
        @include('client.partials.product-card', ['product' => $product, 'heading' => 'h2'])
    @empty
        <div class="ecom-grid-empty">
            <div class="empty-cart box-shadow p-60 text-center">
                @if(request()->filled('q') || request()->filled('category'))
                    <h2 class="mb-20">No products found</h2>
                    <p>Try a shorter search or <a href="{{ url('/shop') }}">show the whole collection</a>.</p>
                @else
                    <h2 class="mb-20">No products yet</h2>
                    <p>Products added from the admin area will show up here.</p>
                @endif
            </div>
        </div>
    @endforelse
</div>
