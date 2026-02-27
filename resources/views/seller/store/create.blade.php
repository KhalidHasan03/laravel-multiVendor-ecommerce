@extends('seller.layouts.layout')
@section('seller_page_title')
Create New Store -> Seller Dashboard
@endSection

@section('seller_layout')

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><b>Create Store</b></h5>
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

                <form action="{{ route('create.store') }}" method="POST">
                    @csrf
                    <label for="store_name" class="fw-bold mb-2">Give the name of your Store</label>
                    <input type="text" name="store_name" class="form-control" placeholder="KHS Store">

                    <label for="details" class="fw-bold my-2">Give the Description of your Store</label>
                    <textarea cols="30" rows="10" id="details" name="details" class="form-control"></textarea>

                    <label for="slug" class="fw-bold my-2">Give the slug of your Store</label>
                    <input type="text" name="slug" class="form-control" placeholder="KHS-Store">



                    <button type="submit" class="btn btn-info w-100 my-3">Add Store</button>
                </form>
            </div>
        </div>
    </div>

@endSection