<div>
    <style>
        :root {
            --primary-blue: #60b4ff;
            --hot-orange: #ff7e5f;
            --hot-pink: #feb47b;
        }

        .bg-gradient-hot {
            background: linear-gradient(90deg, #ff6b6b, #ff8e53);
            border: none;
            color: white;
        }

        .product-card {
            border-radius: 15px;
            transition: transform 0.3s ease;
        }

        .filter-btn {
            border-radius: 10px !important;
            font-weight: 500;
            padding: 8px 20px;
            border: none;
            background-color: var(--primary-blue);
            color: white;
        }

        .filter-btn.active {
            background: linear-gradient(90deg, #ff5f6d, #ffc371);
        }

        .add-to-cart-group {
            border: 1px solid var(--primary-blue);
            border-radius: 8px;
            overflow: hidden;
            display: inline-flex;
            width: 100%;
        }

        .add-to-cart-group input {
            border: none;
            width: 50px;
            text-align: center;
        }

        .add-to-cart-group .btn-cart {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            flex-grow: 1;
            font-size: 0.9rem;
            padding: 8px;
        }

        .action-icons i {
            font-size: 1.2rem;
            cursor: pointer;
            display: block;
            margin-bottom: 10px;
        }
    </style>

    <section id="product" class="py-5 bg-white">
        <div class="container">

            <div class="row text-center mb-4">
                <div class="col-lg-12">
                    <p class="mb-1 text-secondary">Discover Your Required Product</p>
                    <h2 class="fw-bold">From 267+ Different Vendors, 30+ Categories</h2>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <button class="filter-btn active"><i class="fas fa-fire me-1"></i> Hot in Sale</button>
                        <button class="filter-btn">Gaming Equipments</button>
                        <button class="filter-btn">Shoes</button>
                        <button class="filter-btn">Men's Fashion</button>
                        <button class="filter-btn">Home Decor</button>
                    </div>
                </div>
            </div>

            <div class="row g-4">

                <div class="col-sm-6 col-lg-4">
                    <div class="card product-card border shadow-sm h-100 p-4">

                        <div class="position-relative text-center mb-4">
                            <div class="position-absolute top-0 end-0 action-icons">
                                <i class="fas fa-heart text-danger opacity-50"></i>
                                <i class="fas fa-sync-alt text-info opacity-50"></i>
                            </div>

                            <img src="{{ asset('home_asset/images/bear.jpg') }}" class="img-fluid" alt="Quip Sports X19"
                                style="max-height: 200px;">
                        </div>

                        <div class="text-center">
                            <h5 class="fw-bold mb-1">Product Name</h5>
                            <p class="text-dark fw-bold mb-3">$190.56</p>

                            <div class="add-to-cart-group">
                                <input type="number" value="1" min="1">
                                <button class="btn-cart fw-bold">Add to Cart</button>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

</div>
