@extends('admin.layouts.app')
@section('content')
<div class="container py-4">
  <h2 class="mb-4">Order #{{ $order->id }}</h2>
  <div class="card mb-4">
    <div class="card-body">
      <p><strong>User:</strong> {{ $order->user->name }}</p>
      <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
      <p><strong>Total:</strong> Rs. {{ number_format($order->total, 2) }}</p>
      <p><strong>Date:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
      <p><strong>Shipping Address:</strong><br>
        @php $address = json_decode($order->shipping_address, true); @endphp
        {{ $address['address'] ?? '' }}, {{ $address['city'] ?? '' }} {{ $address['postal'] ?? '' }}
      </p>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <h5>Items</h5>
      <table class="table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order->items as $item)
          <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>Rs. {{ number_format($item->price, 2) }}</td>
            <td>Rs. {{ number_format($item->price * $item->quantity, 2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
