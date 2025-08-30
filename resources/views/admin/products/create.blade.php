@extends('admin.layouts.app')

@section('content')
<h1 class="h3 mb-4">Create Product</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm bg-dark text-white">
    @csrf
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input name="name" class="form-control bg-secondary text-white border-0" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input name="slug" class="form-control bg-secondary text-white border-0" value="{{ old('slug') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input name="price" type="number" step="0.01" class="form-control bg-secondary text-white border-0" value="{{ old('price') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input name="stock" type="number" class="form-control bg-secondary text-white border-0" value="{{ old('stock', 0) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select bg-secondary text-white border-0" required>
            <option value="">--None--</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Main Image</label>
        <input type="file" name="image" class="form-control bg-secondary text-white border-0">
    </div>

    <div class="mb-3">
        <label class="form-label">Additional Images</label>
        <!-- FilePond input -->
        <input type="file" name="images[]" id="images" multiple>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control bg-secondary text-white border-0" rows="3">{{ old('description') }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Create</button>
</form>

{{-- FilePond scripts --}}
<link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
<link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet" />

<script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
<script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
<script src="https://unpkg.com/filepond/dist/filepond.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Register plugins
    FilePond.registerPlugin(
        FilePondPluginImagePreview,
        FilePondPluginFileValidateType,
        FilePondPluginFileValidateSize
    );

    // Turn input into FilePond uploader
    FilePond.create(document.querySelector('#images'), {
        acceptedFileTypes: ['image/*'],
        allowMultiple: true,
        maxFileSize: '5MB',
        storeAsFile: true, // keep it as normal file input for Laravel
        stylePanelLayout: 'compact circle', // smaller, round panel
        stylePanelAspectRatio: 0.5, // reduce height
        styleLoadIndicatorPosition: 'bottom right',
        styleButtonRemoveItemPosition: 'bottom center',
        styleButtonProcessItemPosition: 'bottom center'
    });
});
</script>

{{-- Extra CSS for styling --}}
<style>
.card {
    border-radius: 15px;
}

.filepond--root {
    max-width: 400px;
    margin: 0 auto 1rem auto;
}

.filepond--drop-label {
    font-size: 0.9rem;
    color: #fff;
}

.btn-success {
    background-color: #334a85;
    border-color: #334a85;
}

.btn-success:hover {
    background-color: #556db3;
    border-color: #556db3;
}

.form-control:focus, .form-select:focus {
    box-shadow: 0 0 0 0.2rem rgba(51, 74, 133, 0.25);
}

/* Change the text color inside FilePond drop area */
.filepond--drop-label {
    color: #a6b7e2; /* your futuristic light blue color */
    font-weight: 500;
    font-size: 0.95rem;
}

/* Optional: placeholder text in file items */
.filepond--item-panel {
    color: #ffffff; /* make file names visible in white */
}
</style>
@endsection
