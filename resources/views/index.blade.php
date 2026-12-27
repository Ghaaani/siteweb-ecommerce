@extends('client.layouts.app')

@section('title', 'Home')
@section('meta', 'A demo phone store by Imagin Creative: free delivery on every order and a two-step checkout by card or PayPal (simulated).')

@section('content')

<!-- HERO: one printed sheet of halftone dots behind the product -->
<section class="ecom-hero" aria-labelledby="hero-title">
    <div class="ecom-halftone" aria-hidden="true"></div>
    <div class="container">
        <div class="ecom-hero-inner">
            <div class="ecom-hero-copy">
                <h1 class="ecom-hero-title ecom-rise" id="hero-title">Phones, free delivery and a two&#8209;step checkout.</h1>
                <p class="ecom-hero-sub ecom-rise">A demo store built by Imagin Creative in Fes. Pick a phone, add it to your cart and try the checkout with a test card or PayPal. Nothing is charged.</p>
                <div class="ecom-hero-actions ecom-rise">
                    <a href="/shop" class="ecom-cta">Browse the phones</a>
                    <a href="#popular" class="ecom-hero-link">See popular picks</a>
                </div>
            </div>
            <div class="ecom-hero-media">
                <img src="{{ asset('client/img/banner/1.jpg') }}" alt="Aria Slim, gold: a thin phone shown from the side and the front"
                    width="370" height="350" fetchpriority="high" decoding="async">
            </div>
        </div>
        <ul class="ecom-facts" aria-label="Store promises">
            <li><i class="zmdi zmdi-truck" aria-hidden="true"></i> Free delivery on every order</li>
            <li><i class="zmdi zmdi-card" aria-hidden="true"></i> Pay by card or PayPal</li>
            <li><i class="zmdi zmdi-favorite-outline" aria-hidden="true"></i> Save favourites without an account</li>
        </ul>
    </div>
</section>

<div id="page-content" class="page-wrapper">

    @if($categories->isNotEmpty())
    <section class="ecom-section" aria-labelledby="cat-title">
        <div class="container">
            <div class="ecom-section-head">
                <h2 id="cat-title">Shop by category</h2>
                <a href="/shop" class="ecom-hero-link">All products</a>
            </div>
            <div class="ecom-cat-grid">
                @foreach ($categories as $category)
                    @php $cover = $covers[$category->id] ?? null; @endphp
                    <a class="ecom-cat-card" href="/shop?category={{ $category->id }}">
                        <img src="{{ $cover ? asset('storage/images/product/'.$cover->image) : asset('client/img/banner/2.jpg') }}" alt="" width="270" height="300" loading="lazy" decoding="async">
                        <span class="ecom-cat-name">{{ $category->name }} <span aria-hidden="true">→</span></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if($products->isNotEmpty())
    <section class="ecom-section ecom-section--tint" aria-labelledby="new-title">
        <div class="container">
            <div class="ecom-section-head">
                <h2 id="new-title">New in the store</h2>
            </div>
            <div class="ecom-product-grid">
                @foreach ($products as $product)
                    @include('client.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="ecom-section" id="popular" aria-labelledby="popular-title">
        <div class="container">
            <div class="ecom-section-head">
                <h2 id="popular-title">Popular picks</h2>
            </div>
            @if($productss->isNotEmpty())
                <div class="ecom-product-grid">
                    @foreach($productss as $product)
                        @include('client.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @else
                <div class="empty-cart p-60 text-center">
                    <p class="mb-0">No popular products yet. Mark a product as popular in the admin area to show it here.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- NEWSLETTER SECTION START -->
    <section class="newsletter-section ecom-section ecom-section--tint" aria-labelledby="newsletter-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="newsletter">
                        <div class="newsletter-info text-center">
                            <h2 class="newsletter-title" id="newsletter-title">Hear when new phones arrive</h2>
                            <p>One short email when new stock lands. Nothing else.</p>
                        </div>
                        <div class="subcribe clearfix">
                            <form action="{{ route('subscriber.store') }}" method="POST" id="newsletter-form">
                                @csrf
                                <label class="visually-hidden" for="newsletter-email">Email address</label>
                                <input type="email" name="email" id="newsletter-email" required spellcheck="false"
                                    autocomplete="email" placeholder="you@example.com"/>
                                <button class="submit-btn-2 btn-hover-2" type="submit">Subscribe</button>
                            </form>
                        </div>
                        <p id="newsletter-message" class="mt-10 text-center" role="status" aria-live="polite"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- NEWSLETTER SECTION END -->
</div>
<!-- END PAGE CONTENT -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('#newsletter-form').on('submit', function (e) {
            e.preventDefault();
            var email = $('#newsletter-email').val();
            var message = $('#newsletter-message');
            if (!email || email.indexOf('@') === -1) {
                message.text('Please enter a valid email address, for example you@example.com.').css('color', 'var(--ecom-danger)');
                return;
            }
            var button = $('#newsletter-form button').prop('disabled', true);
            $.ajax({
                url: $('#newsletter-form').attr('action'),
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: { email: email },
                success: function (response) {
                    message.text(response.message || 'Thanks! You are on the list.').css('color', 'var(--ecom-success)');
                    $('#newsletter-email').val('');
                },
                error: function (xhr) {
                    var msg = 'Could not save your email right now — please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) { msg = xhr.responseJSON.message; }
                    message.text(msg).css('color', 'var(--ecom-danger)');
                },
                complete: function () { button.prop('disabled', false); }
            });
        });
    });
</script>

@endsection
