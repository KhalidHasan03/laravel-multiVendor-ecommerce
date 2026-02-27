    @extends('admin.layouts.layout')
@section('admin_page_title')
Edit -> Sub-Category
@endSection

@section('admin_layout')

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><b>Edit Sub-Category</b></h5>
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

                <form action="{{ route('update.subcat', $subcategory_info->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label for="subcategory_name" class="fw-bold mb-2">subCategory Name:</label>
                    <input type="text" name="subcategory_name" class="form-control" value="{{ $subcategory_info->subcategory_name }}">

                    <button type="submit" class="btn btn-info w-100 my-3">Update Sub Category</button>
                </form>
            </div>
        </div>
    </div>

@endSection