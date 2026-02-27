@extends('admin.layouts.layout')
@section('admin_page_title')
Edit -> Store
@endSection

@section('admin_layout')

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><b>Edit Your Created Product</b></h5>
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

                <form action="{{ route('update.product', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <label for="product_name" class="fw-bold mb-2">Product Name:</label>
                    <input type="text" name="product_name" class="form-control" value="{{ $product->product_name }}">

                    <label for="description" class="fw-bold mb-2">Description:</label>
                    <textarea name="description" class="form-control">{{ $product->description }}</textarea>

                    <label for="regular_price" class="fw-bold mb-2">Regular Price:</label>
                    <input type="number" name="regular_price" class="form-control" value="{{ $product->regular_price }}">

                    <label for="stock_quantity" class="fw-bold mb-2">Stock Quantity:</label>
                    <input type="number" name="stock_quantity" class="form-control" value="{{ $product->stock_quantity }}">

                    <button type="submit" class="btn btn-info w-100 my-3">Update Product</button>
                </form>
            </div>
        </div>
    </div>

@endSection