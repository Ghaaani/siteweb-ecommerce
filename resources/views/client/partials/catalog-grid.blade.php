<p class="my-4" id="showing-count" role="status">{{ $productss->count() }} {{ Str::plural('product', $productss->count()) }}</p>
<div class="row" id="product-container">
    @forelse($productss as $product)
        <div class="col-xl-3 col-md-6 col-lg-4">
            @include('client.partials.product-card', ['product' => $product])
        </div>
    @empty
        <div class="col-12">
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
