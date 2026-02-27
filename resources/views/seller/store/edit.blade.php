    @extends('admin.layouts.layout')
@section('admin_page_title')
Edit -> Store
@endSection

@section('admin_layout')

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><b>Edit Your Created Store</b></h5>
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

                <form action="{{ route('update.store', $store->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label for="store_name" class="fw-bold mb-2">Store Name:</label>
                    <input type="text" name="store_name" class="form-control" value="{{ $store->store_name }}">
                    <label for="slug" class="fw-bold mb-2">Slug:</label>
                    <input type="text" name="slug" class="form-control" value="{{ $store->slug }}">
                    <label for="details" class="fw-bold mb-2">Details:</label>
                    <textarea name="details" class="form-control">{{ $store->details }}</textarea>
                    
                    <button type="submit" class="btn btn-info w-100 my-3">Update Store</button>
                </form>
            </div>
        </div>
    </div>

@endSection