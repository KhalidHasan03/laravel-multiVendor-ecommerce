@extends('seller.layouts.layout')
@section('seller_page_title')
Add Product On -> Seller Dashboard
@endSection

@section('seller_layout')

    <div class="row">
         <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><b>Add Product</b></h5>
                <hr>
            </div>
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        @foreach ($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('vendor.product.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <livewire:category-subcategory />
                    
                    <label for="product_name" class="fw-bold mb-2">Product Name</label>
                    <input type="text" name="product_name" class="form-control mb-3" placeholder="Enter your Product Name">

                    <label for="image" class="fw-bold mb-2">Product Image</label>
                    <input type="file" name="image" class="form-control mb-3" multiple>

                    <label for="description" class="fw-bold mb-2">Description</label>
                    <textarea name="description" rows="5" cols="5" class="form-control mb-3" placeholder="Enter your Product Description"></textarea>

                    <label for="sku" class="fw-bold mb-2">SKU</label>
                    <input type="text" name="sku" class="form-control mb-3" placeholder="Enter your Product SKU">

                     <label for="store_id" class="fw-bold mb-2">Choose Your Store</label>
                     <select name="store_id" id="store_id" class="form-control mb-3">
                         <option value="">Select Store</option>

                            @foreach($stores as $store)
                                <option value="{{ $store->id }}">{{ $store->store_name }}</option>
                            @endforeach
                        
                     </select>

                    <label for="regular_price" class="fw-bold mb-2">Regular Price</label>
                    <input type="number" name="regular_price" class="form-control mb-3" placeholder="Enter your Product Regular Price">

                    <label for="discounted_price" class="fw-bold mb-2">Discounted Price (if any  discount available)</label>
                    <input type="number" name="discounted_price" class="form-control mb-3" placeholder="Enter your Product Discounted Price">

                    <label for="tax_rate" class="fw-bold mb-2">Tax Rate</label>
                    <input type="number" name="tax_rate" step=".01" class="form-control mb-3" placeholder="Enter your Product Tax Rate">

                    <label for="stock_quantity" class="fw-bold mb-2">Stock Quantity</label>
                    <input type="number" name="stock_quantity" class="form-control mb-3" placeholder= "Enter your Product Stock Quantity">

                    <label for="slug" class="fw-bold mb-2">Slug</label>
                    <input type="text" name="slug" class="form-control mb-3">

                    <label for="meta_title" class="fw-bold mb-2">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control mb-3" placeholder="Enter your Product Meta Title">

                    <label for="meta_description" class="fw-bold mb-2">Meta Description</label>
                    <input type="text" name="meta_description" class="form-control mb-3" placeholder="Enter your Product Meta Description">
                    <button type="submit" class="btn btn-info w-100 my-3">Add Product</button>
                </form>
            </div>
        </div>
    </div>

@endSection