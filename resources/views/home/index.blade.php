@extends('layouts.user')

@section('home')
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

                    <a href="#" class="btn btn-dark px-5 py-2 rounded-0 fw-semibold"
                        style="box-shadow: 0 0 10px rgba(0,0,0,0.2);">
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
                <div class="p-5 text-white rounded-3 h-100" style="background: linear-gradient(135deg, #4facfe, #f093fb);">
                    <div class="row align-items-center h-100">
                        <div class="col-md-7">
                            <h1 class="fw-bold display-3">75%</h1>
                            <h4 class="fw-semibold">Flat Discount</h4>
                            <p class="mb-0">
                                Because of store opening carnival, we are providing huge discounts.
                            </p>
                        </div>
                        <div class="col-md-5 text-center">
                            <img src="{{ asset('home_asset/images/str.png') }}" class="img-fluid" alt="Product">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Small Cards -->
            <div class="col-lg-4">
                <div class="d-flex flex-column p-3 gap-4 h-100">

                    <div class="row align-items-center rounded-2 my-2 h-100"
                        style="background: linear-gradient(135deg, #3bc6ec, #3377c5);">
                        <div class="col-md-5 text-center">
                            <img src="{{ asset('home_asset/images/str.png') }}" class="img-fluid" alt="Product">
                        </div>

                        <div class="col-md-7 text-white my-2">
                            <h4 class="fw-semibold">Flat Discount</h4>
                            <p class="mb-0">
                                Because of store opening carnival, we are providing huge discounts.
                            </p>
                        </div>

                    </div>

                    <div class="row align-items-center rounded-2 my-2 h-100"
                        style="background: linear-gradient(135deg, #e263e4, #da3e49);">
                        <div class="col-md-7 text-white my-2">
                            <h4 class="fw-semibold">Flat Discount</h4>
                            <p class="mb-0">
                                Because of store opening carnival, we are providing huge discounts.
                            </p>
                        </div>
                        <div class="col-md-5 text-center">
                            <img src="{{ asset('home_asset/images/str.png') }}" class="img-fluid" alt="Product">
                        </div>
                    </div>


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
                        <a href="#" class="product-category text-decoration-none"> Desart Candle <span>25
                                items</span></a>
                        <img src="{{ asset('home_asset/images/desart_candle.jpg') }}" alt="Image"
                            class="img-fluid rounded-2">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="product-item sm-height bg-gray mb-4">
                        <a href="#" class="product-category text-decoration-none">Drinks <span>25 items</span></a>
                        <img src="{{ asset('home_asset/images/juce_candle.jpg') }}" alt="Image"
                            class="img-fluid rounded-2">
                    </div>

                    <div class="product-item sm-height bg-gray">
                        <a href="#" class="product-category text-decoration-none">Flowers <span>25 items</span></a>
                        <img src="{{ asset('home_asset/images/flowers.jpg') }}" alt="Image" class="img-fluid rounded-2">
                    </div>
                </div>
            </div>
        </div>
    </div>


    @livewire('HomeProductFilterComponent')


@endsection
