@extends('admin.layouts.app')

@section('content')
<h1 class="h3 mb-4 text-light">Edit Product #{{ $product->id }}</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm bg-dark text-light">
    @csrf @method('PUT')

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input name="name" value="{{ $product->name }}" class="form-control bg-secondary text-light border-0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input name="slug" value="{{ $product->slug }}" class="form-control bg-secondary text-light border-0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input name="price" type="number" step="0.01" value="{{ $product->price }}" class="form-control bg-secondary text-light border-0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input name="stock" type="number" value="{{ $product->stock }}" class="form-control bg-secondary text-light border-0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select bg-secondary text-light border-0" required>
            <option value="">--None--</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @if($product->category_id == $c->id) selected @endif>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Current Image</label><br>
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" style="max-width:120px; border-radius:6px;">
        @endif
    </div>

    <div class="mb-3">
        <label class="form-label">New Main Image</label>
        <input type="file" name="image" class="form-control bg-secondary text-light border-0">
    </div>

    <div class="mb-3">
        <label class="form-label">Existing Additional Images</label><br>
        @foreach($product->images as $img)
            <img src="{{ asset('storage/'.$img->image) }}" style="max-width:100px; border-radius:6px;" class="me-2 mb-2">
        @endforeach
    </div>

    <div class="mb-3">
        <label class="form-label">Upload New Additional Images</label>
        <input type="file" name="images[]" id="images" multiple>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control bg-secondary text-light border-0" rows="3">{{ $product->description }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
</form>

{{-- FilePond scripts --}}
<link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
<link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet" />

<script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
<script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
<script src="https://unpkg.com/filepond/dist/filepond.js"></script>

<style>
    /* FilePond drag area smaller and themed */
    .filepond--root {
        font-size: 0.85rem;
        height: 100px !important;
        background-color: #2c2f48;
        border-radius: 8px;
    }

    .filepond--drop-label {
        color: #a6b7e2;
        font-weight: 500;
    }

    .filepond--item-panel {
        color: #ffffff;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        FilePond.registerPlugin(
            FilePondPluginImagePreview,
            FilePondPluginFileValidateType,
            FilePondPluginFileValidateSize
        );

        FilePond.create(document.querySelector('#images'), {
            acceptedFileTypes: ['image/*'],
            allowMultiple: true,
            maxFileSize: '5MB',
            storeAsFile: true
        });
    });
</script>
@endsection
