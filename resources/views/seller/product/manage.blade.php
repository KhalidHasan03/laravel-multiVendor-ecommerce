@extends('seller.layouts.layout')
@section('seller_page_title')
Manage Store -> Seller Dashboard
@endSection

@section('seller_layout')

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mt-3"><b>All the Added Products</b></h5>
                <hr class="mb-0">
            </div>

            @if(session('success'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>Product Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->product_name }}</td>
                                <td>{{ $product->description }}</td>
                                <td>{{ $product->regular_price }}</td>
                                <td>{{ $product->stock_quantity }}</td>
                                <td>{{ $product->stock_status }}</td>
                                <td class="col-md-3">
                                    <a href="{{ route('show.product', $product->id) }}" class="btn btn-success mx-2">Edit</a>
                                    <form action="{{ route('delete.product', $product->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <input type="submit" class="btn btn-danger" onclick="return confirm('Are you Sure You want to Delete this Store?')" value="Delete">
                                    </form>
                                </td>
                            </tr>
                            @endforeach 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endSection