@extends('admin.layouts.app')

@section('content')
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Products</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-success">Create Product</a>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $p)
          <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>Rs. {{ number_format($p->price,2) }}</td>
            <td>{{ $p->stock }}</td>
            <td>
              <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-primary btn-sm me-2">Edit</a>
              <form method="POST" action="{{ route('admin.products.destroy', $p->id) }}" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    {{ $products->links() }}
  </div>
@endsection
