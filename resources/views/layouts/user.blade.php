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
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="site-wrap">
        <div class="site-navbar bg-white py-2">
            {{-- Search Section --}}
            <div class="search-wrap">
                <div class="container">
                    <a href="#" class="search-close js-search-close"><span class="icon-close2"></span></a>
                    @livewire('ProductSearchComponent')
                </div>
            </div>

            <div class="container">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="logo">
                        <div class="site-logo">
                            <a href="#" class="js-logo-clone text-decoration-none">Lumos Glow</a>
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
                        <a href="#" class="icons-btn d-inline-block text-decoration-none js-search-open"><span
                                class="icon-search"></span></a>
                        <a href="#" class="icons-btn d-inline-block text-decoration-none"><span
                                class="icon-heart-o"></span></a>
                        <a href="{{ route('product.cart') }}" class="icons-btn d-inline-block bag text-decoration-none">
                            <span class="icon-shopping-bag"></span>
                            <span class="number">2</span>
                        </a>
                        <a href="#" class="site-menu-toggle js-menu-toggle ml-3 d-inline-block d-lg-none"><span
                                class="icon-menu"></span></a>
                    </div>
                </div>
            </div>
        </div>


        {{-- DYNAMIC CONTENT AREA --}}
        <main>
            {{ $slot }}
        </main>


        <footer class="site-footer custom-border-top">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                        <h3 class="footer-heading mb-4">Promo</h3>
                        <a href="#" class="block-6">
                            <img src="{{ asset('home_asset/images/promo.jpg') }}" alt="Image placeholder"
                                class="img-fluid rounded mb-4">
                            <h3 class="font-weight-light  mb-0">Find Your Perfect Candle for your perfect Situation</h3>
                            <p>Promo from February 15 &mdash; 25, 2026</p>
                        </a>
                    </div>
                    <div class="col-lg-5 ml-auto mb-5 mb-lg-0">
                        <div class="row">
                            <div class="col-md-12">
                                <h3 class="footer-heading mb-4">Services</h3>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <ul class="list-unstyled">
                                    <li><a href="#">Sell online</a></li>
                                    <li><a href="#">Dropshipping</a></li>
                                    <li><a href="#">Website development</a></li>
                                    <li><a href="#">Shopping cart</a></li>
                                    <li><a href="#">Store builder</a></li>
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

    @livewireScripts
</body>

</html>

