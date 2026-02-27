<!DOCTYPE html>
<html lang="en">

<head>
    <title>Home Page</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Mukta:300,400,700">
    <link rel="stylesheet" href="{{ asset('home_asset/fonts/icomoon/style.css') }}">

    <link rel="stylesheet" href="{{ asset('home_asset/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/owl.theme.default.min.css') }}">

    <link rel="stylesheet" href="{{ asset('home_asset/css/aos.css') }}">

    <link rel="stylesheet" href="{{ asset('home_asset/css/style.css') }}">
</head>

<body>

    <div class="site-wrap">


        <div class="site-navbar bg-white py-2">

            <div class="search-wrap">
                <div class="container">
                    <a href="#" class="search-close js-search-close"><span class="icon-close2"></span></a>
                    <form action="#" method="post">
                        <input type="text" class="form-control" placeholder="Search keyword and hit enter...">
                    </form>
                </div>
            </div>

            <div class="container">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="logo">
                        <div class="site-logo">
                            <a href="#s" class="js-logo-clone">Lumos Glow</a>
                        </div>
                    </div>
                    <div class="main-nav d-none d-lg-block">
                        <nav class="site-navigation text-right text-md-center" role="navigation">
                            <ul class="site-menu js-clone-nav d-none d-lg-block">

                                <li><a href="#">Home</a></li>

                                <li><a href="#">Shop</a></li>
                                <li><a href="#">New Arrivals</a></li>
                                <li><a href="#">Catalogue</a></li>
                                <li><a href="#">Contact</a></li>
                            </ul>
                        </nav>
                    </div>
                    <div class="icons">
                        <a href="#" class="icons-btn d-inline-block js-search-open"><span
                                class="icon-search"></span></a>
                        <a href="#" class="icons-btn d-inline-block"><span class="icon-heart-o"></span></a>
                        <a href="#" class="icons-btn d-inline-block bag">
                            <span class="icon-shopping-bag"></span>
                            <span class="number">2</span>
                        </a>
                        <a href="#" class="site-menu-toggle js-menu-toggle ml-3 d-inline-block d-lg-none"><span
                                class="icon-menu"></span></a>
                    </div>
                </div>
            </div>
        </div>


        {{-- The Main Body page --}}
        <main>

            {{ $slot }}

            <section class="py-5" style="background:#fdf1ec;">
                <div class="container">
                    <div class="row align-items-center min-vh-75">

                        <!-- Image -->
                        <div class="col-lg-6 text-center mb-4 mb-lg-0">
                            <img src="{{ asset('home_asset/images/str.png') }}" alt="Premium Product" class="img-fluid"
                                style="max-height:550px;">
                        </div>

                        <!-- Content -->
                        <div class="col-lg-6 ps-lg-5">
                            <span class="text-uppercase text-muted small fw-semibold" style="letter-spacing:4px;">
                                New Collection 2026
                            </span>

                            <h1 class="fw-bold mt-3 mb-4" style="font-size:3.5rem; line-height:1.15;">
                                Timeless Luxury<br>
                                For Your Space
                            </h1>

                            <p class="text-muted mb-4" style="max-width:420px;">
                                Crafted with elegance and precision to elevate your lifestyle.
                                Discover our premium handmade collection.
                            </p>

                            <a href="#" class="btn btn-dark px-5 py-2 rounded-0 fw-semibold" style="box-shadow: 0 0 10px rgba(0,0,0,0.2);">
                                Explore Collection
                            </a>
                        </div>

                    </div>
                </div>
            </section>


            <div class="container my-5">

                <!-- TOP PROMO SECTION -->
                <div class="row g-4">
                    <!-- Left Big Banner -->
                    <div class="col-lg-8">
                        <div class="p-5 text-white rounded-4 h-100"
                            style="background: linear-gradient(135deg, #4facfe, #f093fb);">
                            <div class="row align-items-center h-100">
                                <div class="col-md-7">
                                    <h1 class="fw-bold display-4">75%</h1>
                                    <h4 class="fw-semibold">Flat Discount</h4>
                                    <p class="mb-0">
                                        Because of store opening carnival, we are providing huge discounts.
                                    </p>
                                </div>
                                <div class="col-md-5 text-center">
                                    <img src="{{ asset('home_asset/images/str.png') }}" class="img-fluid"
                                        alt="Product">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Small Cards -->
                    <div class="col-lg-4">
                        <div class="d-flex flex-column gap-4 h-100">

                            <div class="p-4 my-3 text-white rounded-4"
                                style="background: linear-gradient(135deg, #8e2de2, #4a00e0);">
                                <h5 class="fw-bold">Comfy</h5>
                                <p class="mb-0">Bean Bag Chair</p>

                            </div>

                            <div class="p-4 my-3 text-white rounded-4"
                                style="background: linear-gradient(135deg, #43cea2, #185a9d);">
                                <h5 class="fw-bold">VR</h5>
                                <p class="mb-0">Glasses</p>
                            </div>


                        </div>
                    </div>
                </div>
            </div>


            <div class="container my-5 card" style="background: transparent; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                <div class="row">
                    <div class="col-md-4 order-2 align-self-start">
                        <div class="site-block-cover-content my-5">
                            <div class="col-md-6 order-1 align-self-end">
                                <img src="{{ asset('home_asset/images/bear.jpg') }}" alt="Image"
                                    class="img-fluid">
                            </div>
                            <h1>Summer Sale</h1>
                            <p><a href="#" class="btn btn-black rounded-0">Shop Now</a></p>
                        </div>
                    </div>

                    <div class="col-md-4 order-2 align-self-start">
                        <div class="site-block-cover-content my-5">
                            <div class="col-md-6 order-1 align-self-end">
                                <img src="{{ asset('home_asset/images/str.png') }}" alt="Image"
                                    class="img-fluid">
                            </div>
                            <h1>Summer Sale</h1>
                            <p><a href="#" class="btn btn-black rounded-0">Shop Now</a></p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Discover Collections --}}
            <div class="site-section">
                <div class="container">
                    <div class="title-section mb-5">
                        <h2 class="text-uppercase"><span class="d-block">Discover</span> The Collections</h2>
                    </div>
                    <div class="row align-items-stretch">
                        <div class="col-lg-8">
                            <div class="product-item sm-height full-height bg-gray">
                                <a href="#" class="product-category"> Desart Candle <span>25 items</span></a>
                                <img src="{{ asset('home_asset/images/desart_candle.jpg') }}" alt="Image"
                                    class="img-fluid">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="product-item sm-height bg-gray mb-4">
                                <a href="#" class="product-category">Drinks <span>25 items</span></a>
                                <img src="{{ asset('home_asset/images/juce_candle.jpg') }}" alt="Image"
                                    class="img-fluid">
                            </div>

                            <div class="product-item sm-height bg-gray">
                                <a href="#" class="product-category">Flowers <span>25 items</span></a>
                                <img src="{{ asset('home_asset/images/flowers.jpg') }}" alt="Image"
                                    class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- FLASH SALE -->
            <div class="container my-5">

                <div class="mt-5 p-5 rounded-4 text-white"
                    style="background: linear-gradient(135deg, #ff7a18, #ff4ecd);">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h2 class="fw-bold">Flash Sell Ending</h2>
                        </div>

                        <div class="col-lg-6">
                            <div class="d-flex gap-3 justify-content-lg-end justify-content-start">
                                <div class="bg-white text-dark text-center rounded-3 px-4 py-3">
                                    <h3 class="fw-bold mb-0">07</h3>
                                    <small>Days</small>
                                </div>
                                <div class="bg-white text-dark text-center rounded-3 px-4 py-3">
                                    <h3 class="fw-bold mb-0">12</h3>
                                    <small>Hours</small>
                                </div>
                                <div class="bg-white text-dark text-center rounded-3 px-4 py-3">
                                    <h3 class="fw-bold mb-0">59</h3>
                                    <small>Mins</small>
                                </div>
                                <div class="bg-white text-dark text-center rounded-3 px-4 py-3">
                                    <h3 class="fw-bold mb-0">59</h3>
                                    <small>Secs</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>


        <footer class="site-footer custom-border-top">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                        <h3 class="footer-heading mb-4">Promo</h3>
                        <a href="#" class="block-6">
                            <img src="{{ asset('home_asset/images/promo.jpg') }}" alt="Image placeholder"
                                class="img-fluid rounded mb-4">
                            <h3 class="font-weight-light  mb-0">Finding Your Perfect Shirts This Summer</h3>
                            <p>Promo from July 15 &mdash; 25, 2019</p>
                        </a>
                    </div>
                    <div class="col-lg-5 ml-auto mb-5 mb-lg-0">
                        <div class="row">
                            <div class="col-md-12">
                                <h3 class="footer-heading mb-4">Quick Links</h3>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <ul class="list-unstyled">
                                    <li><a href="#">Sell online</a></li>
                                    <li><a href="#">Features</a></li>
                                    <li><a href="#">Shopping cart</a></li>
                                    <li><a href="#">Store builder</a></li>
                                </ul>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <ul class="list-unstyled">
                                    <li><a href="#">Mobile commerce</a></li>
                                    <li><a href="#">Dropshipping</a></li>
                                    <li><a href="#">Website development</a></li>
                                </ul>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <ul class="list-unstyled">
                                    <li><a href="#">Point of sale</a></li>
                                    <li><a href="#">Hardware</a></li>
                                    <li><a href="#">Software</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="block-5 mb-5">
                            <h3 class="footer-heading mb-4">Contact Info</h3>
                            <ul class="list-unstyled">
                                <li class="address">NotunBazar, Dhaka, Bangladesh</li>
                                <li class="phone"><a href="tel://23923929210">+880 1774915189</a></li>
                                <li class="email">khalidhasanshafi@gmail.com</li>
                            </ul>
                        </div>

                        <div class="block-7">
                            <form action="#" method="post">
                                <label for="email_subscribe" class="footer-heading">Subscribe</label>
                                <div class="form-group">
                                    <input type="text" class="form-control py-4" id="email_subscribe"
                                        placeholder="Email">
                                    <input type="submit" class="btn btn-sm btn-primary" value="Send">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="row pt-5 mt-5 text-center">
                    <div class="col-md-12">
                        <p>
                            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                            Copyright &copy;
                            <script>
                                document.write(new Date().getFullYear());
                            </script> All rights reserved by <a href="#" target="_blank"
                                class="text-primary">Khalid Shafi</a>
                            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        </p>
                    </div>

                </div>
            </div>
        </footer>
    </div>

    <script src="{{ asset('home_asset/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('home_asset/js/jquery-ui.js') }}"></script>
    <script src="{{ asset('home_asset/js/popper.min.js') }}"></script>
    <script src="{{ asset('home_asset/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('home_asset/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('home_asset/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('home_asset/js/aos.js') }}"></script>

    <script src="{{ asset('home_asset/js/main.js') }}"></script>

</body>

</html>
