    @extends('admin.layouts.layout')
@section('admin_page_title')
Edit -> Default Attribute
@endSection

@section('admin_layout')

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><b>Edit Default Attribute</b></h5>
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

                <form action="{{ route('update.attribute', $attribute_info->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label for="attribute_value" class="fw-bold mb-2">Attribute Value:</label>
                    <input type="text" name="attribute_value" class="form-control" value="{{ $attribute_info->attribute_value }}">
                    <button type="submit" class="btn btn-info w-100 my-3">Update Default Attribute</button>
                </form>
            </div>
        </div>
    </div>

@endSection