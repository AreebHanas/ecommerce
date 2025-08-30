@extends('admin.layouts.app')
@section('content')
<div class="container">
    <h1 class="h3 mb-4 text-light">Edit Category</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm bg-dark text-light">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control bg-secondary text-light border-0" value="{{ $category->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control bg-secondary text-light border-0" value="{{ $category->slug }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            @if($category->image)
                <img src="{{ asset('storage/'.$category->image) }}" style="max-width:150px" class="mb-2 rounded">
            @else
                <span class="text-muted">No image uploaded</span>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">New Image (optional)</label>
            <input type="file" name="image" class="form-control bg-secondary text-light border-0" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<style>
    /* Inputs focus effect */
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 8px rgba(51, 74, 133, 0.6);
        border-color: #334a85;
        outline: none;
    }

    /* Buttons hover effect */
    .btn-success:hover {
        background-color: #2c3e75;
        border-color: #2c3e75;
    }
    .btn-secondary:hover {
        background-color: #555a6b;
        border-color: #555a6b;
    }
</style>
@endsection
