
@extends('layouts.app')
@section('content')
<div class="container py-5">
  <h2 class="mb-4">Checkout</h2>
  <div class="row">
    <div class="col-lg-7">
      <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label for="address" class="form-label">Address</label>
          <input type="text" name="address" id="address" value="{{ old('address') }}" required class="form-control">
        </div>
        <div class="mb-3">
          <label for="city" class="form-label">City</label>
          <input type="text" name="city" id="city" value="{{ old('city') }}" required class="form-control">
        </div>
        <div class="mb-3">
          <label for="postal" class="form-label">Postal</label>
          <input type="text" name="postal" id="postal" value="{{ old('postal') }}" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Place Order</button>
      </form>
    </div>
    <div class="col-lg-5">
      <h3>Order Summary</h3>
      <ul class="list-group mb-3">
        @foreach($items as $item)
        <li class="list-group-item d-flex justify-content-between align-items-center">
          {{ $item['product']->name }} x {{ $item['quantity'] }}
          <span>Rs. {{ number_format($item['subtotal'], 2) }}</span>
        </li>
        @endforeach
      </ul>
      <h4>Total: Rs. {{ number_format($total, 2) }}</h4>
    </div>
  </div>
</div>
@endsection
