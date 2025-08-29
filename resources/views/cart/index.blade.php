
@extends('layouts.app')
@section('content')
<div class="container py-5">
  <h2 class="mb-4">Your Cart</h2>
  @if($items->count())
  <form action="{{ route('cart.update') }}" method="POST">
    @csrf
    <table class="table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $item)
        <tr>
          <td>
            <img src="{{ asset('assets/img/' . $item['product']->image) }}" alt="{{ $item['product']->name }}" style="width:60px;">
            {{ $item['product']->name }}
          </td>
          <td>Rs. {{ number_format($item['product']->price, 2) }}</td>
          <td>
            <input type="number" name="quantities[{{ $item['product']->id }}]" value="{{ $item['quantity'] }}" min="1" class="form-control" style="width:80px;">
          </td>
          <td>Rs. {{ number_format($item['subtotal'], 2) }}</td>
          <td>
            <form action="{{ route('cart.remove') }}" method="POST" style="display:inline;">
              @csrf
              <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
              <button type="submit" class="btn btn-danger btn-sm">Remove</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <div class="d-flex justify-content-between align-items-center">
      <h4>Total: Rs. {{ number_format($total, 2) }}</h4>
      <button type="submit" class="btn btn-primary">Update Cart</button>
      <a href="{{ route('checkout.show') }}" class="btn btn-success">Proceed to Checkout</a>
    </div>
  </form>
  @else
  <p>Your cart is empty. <a href="{{ route('shop') }}">Continue shopping</a></p>
  @endif
</div>
@endsection
