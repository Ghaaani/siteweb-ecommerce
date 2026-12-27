<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <title>@hasSection('title') @yield('title') · {{ config('app.name') }} @else {{ config('app.name') }} @endif</title>
    @hasSection('meta')
        <meta name="description" content="@yield('meta')">
    @else
        <meta name="description" content="A demo online store by Imagin Creative: browse phones, add them to a cart and try a simulated card or PayPal checkout.">
    @endif
    <meta name="theme-color" content="#faf8f4">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('client/img/logo/logo.png')}}">

    <!-- Google Fonts (consolidated: every family actually used) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Raleway:400,500,600,700&family=Roboto:400,500,700&display=swap" rel="stylesheet">

    <!-- All CSS Files -->
    <!-- Bootstrap framework main css -->
    <link rel="stylesheet" href="{{ asset('client/css/bootstrap.min.css' )}}">
    <!-- This core.css file contents all plugings css file. -->
    <link rel="stylesheet" href="{{ asset('client/css/core.css' )}}">
    <!-- Theme shortcodes/elements style -->
    <link rel="stylesheet" href="{{ asset('client/css/shortcode/shortcodes.css' )}}">
    <!-- Theme main style -->
    <link rel="stylesheet" href="{{ asset('client/css/style.css' )}}">
    <!-- Responsive css -->
    <link rel="stylesheet" href="{{ asset('client/css/responsive.css' )}}">
    <!-- User style -->
    <link rel="stylesheet" href="{{ asset('client/css/custom.css' )}}">
</head>

<body id="top">
    <a class="ecom-skip-link" href="#main-content">Skip to content</a>
    <p class="ecom-demo-bar">Demo store by Imagin Creative. Products are examples and payments are simulated: no money moves.</p>
    <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->  

    <!-- Body main wrapper start -->
    <div class="wrapper">


        <!-- START HEADER AREA -->
        <header class="header-area header-wrapper ">
            <!-- header-middle-area -->
            <div id="sticky-header" class="header-middle-area plr-185">
                <div class="container-fluid">
                    <div class="full-width-mega-dropdown">
                        <div class="row">
                            <!-- logo -->
                            <div class="col-lg-2 col-md-4">
                                <div class="logo">
                                    <a href="/index" aria-label="Imagin Creative store, home">
                                        <img src="{{ asset('client/img/logo/logo.png')}}" alt="Imagin Creative" width="134" height="63">
                                    </a>
                                </div>
                            </div>
                            <!-- primary-menu -->
                            <div class="col-lg-8 d-none d-lg-block">
                                <nav id="primary-menu">
                                    <ul class="main-menu text-center">
                                        <li><a href="/index">Home</a></li>
                                        <li><a href="/shop">Products</a></li>
                                        <li><a href="/about">About us</a></li>
                                        <li><a href="/contact">Contact</a></li>
                                    </ul>
                                </nav>
                            </div>
                            <!-- phone and tablet menu: the four links stay visible, nothing to open -->
                            <div class="col-12 d-lg-none ecom-mobile-nav-wrap">
                                <nav class="ecom-mobile-nav" aria-label="Main menu">
                                    <a href="/index" @if(request()->is('index')) aria-current="page" @endif>Home</a>
                                    <a href="/shop" @if(request()->is('shop')) aria-current="page" @endif>Products</a>
                                    <a href="/about" @if(request()->is('about')) aria-current="page" @endif>About us</a>
                                    <a href="/contact" @if(request()->is('contact')) aria-current="page" @endif>Contact</a>
                                </nav>
                            </div>
                            <!-- header-search & total-cart -->
                            <div class="col-lg-2 col-md-8">
                                <div class="search-top-cart  f-right">
                                    <!-- header-search -->
                                    <div class="header-search header-search-2 f-left">
                                        <div class="header-search-inner">
                                           <button type="button" class="search-toggle" aria-label="Open search">
                                            <i class="zmdi zmdi-search" aria-hidden="true"></i>
                                           </button>
                                            <form action="{{ url('/shop') }}" method="GET" role="search">
                                                <div class="top-search-box">
                                                    <label class="visually-hidden" for="header-search">Search products</label>
                                                    <input type="search" id="header-search" name="q" maxlength="150" value="{{ request('q') }}" placeholder="Search products…">
                                                    <button type="submit" aria-label="Search">
                                                        <i class="zmdi zmdi-search" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            </form> 
                                        </div>
                                    </div>
                                    <div class="header-account header-account-2 f-left">
                                        <ul class="user-meta">
                                            <li>
                                                <a href="{{ auth()->check() ? '/account' : '/login' }}" aria-label="Account and wish list"><i class="zmdi zmdi-account-o" aria-hidden="true"></i></a>
                                                <ul>
                                                    @auth
                                                        <li><a href="/account">My account</a></li>
                                                        <li><a href="/account">My orders</a></li>
                                                    @endauth
                                                    <li><a href="/wishlist">Wish list</a></li>
                                                    <li><a href="/checkout">Checkout</a></li>
                                                    @auth
                                                        <li>
                                                            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                                                                @csrf
                                                                <button type="submit" class="ecom-logout-link">Log out</button>
                                                            </form>
                                                        </li>
                                                    @else
                                                        <li><a href="/login">Log in</a></li>
                                                        <li><a href="/register">Create account</a></li>
                                                    @endauth
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- total-cart -->
                                    <div class="total-cart total-cart-2 f-left">
                                        <div class="total-cart-in">

                                            <div class="cart-toggler">

                                                @php
                                                    $nb = $number->count();
                                                @endphp

                                                <a href="/cart" aria-label="Cart, {{ $nb }} {{ \Illuminate\Support\Str::plural('product', $nb) }}">
                                                    <span class="cart-quantity" aria-hidden="true">{{$nb}}</span><br>
                                                    <span class="cart-icon">
                                                        <i class="zmdi zmdi-shopping-cart" aria-hidden="true"></i>
                                                    </span>
                                                </a>                            
                                            </div>

                                            <ul>

                                                <li>
                                                    <div class="top-cart-inner your-cart">
                                                        <h5 class="text-capitalize">Your Cart</h5>
                                                    </div>
                                                </li>
                                                
                                                <li>
                                                    <div class="total-cart-pro">
                                                    @foreach ($carts as $cart)
                                                        <!-- single-cart -->
                                                        <div class="single-cart clearfix">
                                                            <div class="cart-img f-left">
                                                                <a href="/single_product/{{ $cart->product_id }}">
                                                                    <img src="{{ $cart->image ? asset('storage/images/product/'.$cart->image) : asset('client/img/cart/1.jpg') }}" alt="{{ $cart->name }}" />
                                                                </a>
                                                                <div class="del-icon">
                                                                    <button type="button" aria-label="Remove {{ $cart->name }}" onclick="ecomRemoveFromCart({{ $cart->id }})"><i class="zmdi zmdi-close" aria-hidden="true"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="cart-info f-left">
                                                                <h6 class="text-capitalize">
                                                                    <a href="/single_product/{{ $cart->product_id }}">{{$cart->name}}</a>
                                                                </h6>
                                                                <p>
                                                                    ${{ number_format($cart->prix, 2) }} × {{$cart->quantity}}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <!-- single-cart -->
                                                    @endforeach
                                                    </div>
                                                </li>

                                                <li>
                                                    <div class="top-cart-inner subtotal">
                                                    <h4 class="text-uppercase g-font-2"> 
                                                        Total <span>${{ number_format($number->sum(fn ($item) => $item->prix * $item->quantity), 2) }}</span>
                                                </h4>
                                                    </div>
                                                </li>

                                                <li>
                                                    <div class="top-cart-inner view-cart">
                                                        <h4 class="text-uppercase">
                                                            <a href="/cart">View cart</a>
                                                        </h4>
                                                    </div>
                                                </li>

                                                <li>
                                                    <div class="top-cart-inner check-out">
                                                        <h4 class="text-uppercase">
                                                            <a href="/checkout">Check out</a>
                                                        </h4>
                                                    </div>
                                                </li>

                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- END HEADER AREA -->

        <!-- START SLIDER AREA -->
        


 




        <main id="main-content" class="ecom-main">

        @yield('content')

        </main>
        <!-- END MAIN CONTENT -->






        <!-- START FOOTER AREA -->
        <footer id="footer" class="footer-area footer-2 section">
            <div class="footer-top footer-top-2 text-center ptb-60">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="footer-logo">
                                <img src="{{asset('client/img/logo/logo.png' )}}" alt="Imagin Creative" width="134" height="63" loading="lazy">
                            </div>
                            <ul class="footer-menu-2">
                                <li><a href="/index">Home</a></li>
                                <li><a href="/shop">Products</a></li>
                                <li><a href="/about">About us</a></li>
                                <li><a href="/contact">Contact</a></li>
                            </ul>                                                  
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom footer-bottom-2 text-center gray-bg">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 col-md-5">
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <p class="ecom-footer-note">© {{ date('Y') }} Imagin Creative · Demo store</p>
                        </div>
                        <div class="col-lg-4 col-md-3">
                            <ul class="footer-payment">
                                <li><img src="{{asset('client/img/payment/1.jpg' )}}" alt="PayPal" width="45" height="30" loading="lazy" decoding="async"></li>
                                <li><img src="{{asset('client/img/payment/2.jpg' )}}" alt="Discover" width="45" height="30" loading="lazy" decoding="async"></li>
                                <li><img src="{{asset('client/img/payment/3.jpg' )}}" alt="Visa" width="45" height="30" loading="lazy" decoding="async"></li>
                                <li><img src="{{asset('client/img/payment/4.jpg' )}}" alt="American Express" width="45" height="30" loading="lazy" decoding="async"></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- END FOOTER AREA -->

    <!-- Placed and deferred so parsing is never blocked -->

    <script defer src="{{ asset('client/js/vendor/jquery-3.6.0.min.js' )}}"></script>
    <script defer src="{{ asset('client/js/bootstrap.bundle.min.js' )}}"></script>
    <!-- All js plugins included in this file. -->
    <script defer src="{{ asset('client/js/plugins.js' )}}"></script>
    <!-- Main js file that contents all jQuery plugins activation. -->
    <script defer src="{{ asset('client/js/main.js' )}}"></script>
    <script defer src="{{ asset('client/js/ecom-shop.js' )}}"></script>

</body>

</html>