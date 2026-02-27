@extends('admin.layouts.layout')
@section('admin_page_title')
Create -> Default Attribute
@endSection

@section('admin_layout')

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><b>Create Default Attribute</b></h5>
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

                <form action="{{ route('defaultAttribute.create') }}" method="POST">
                    @csrf
                    <label for="attribute_value" class="fw-bold mb-2">Attribute Value</label>
                    <input type="text" name="attribute_value" class="form-control" placeholder="M /XL / small / large">

                    {{-- <label for="category_id" class="fw-bold mb-2">Select Category</label>
                    <select name="category_id" id="category_id" class="form-control">
                        <option value="">Select Category</option>
                        
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select> --}}

                    <button type="submit" class="btn btn-info w-100 my-3">Add Attribute</button>
                </form>
            </div>
        </div>
    </div>

@endSection