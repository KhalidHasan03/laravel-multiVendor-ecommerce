@extends('admin.layouts.layout')
@section('admin_page_title')
Manage -> Sub-Category
@endSection

@section('admin_layout')

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><b>All Sub-Category</b></h5>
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
                                <th>Sub Category</th>
                                <th>Category</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($subcategories as $subcat)
                            <tr>
                                <td>{{ $subcat->id }}</td>
                                <td>{{ $subcat->subcategory_name }}</td>
                                <td>{{ $subcat->category->category_name }}</td>
                                <td>
                                    <a href="{{ route('show.subcat', $subcat->id) }}" class="btn btn-success mx-2">Edit</a>
                                    <form action="{{ route('delete.subcat', $subcat->id) }}" method="POST" style="display: inline-block;">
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