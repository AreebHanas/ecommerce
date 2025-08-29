@extends('admin.layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3">Orders</h1>
</div>
<div class="table-responsive">
  <table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>User</th>
        <th>Status</th>
        <th>Total</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($orders as $order)
        <tr>
          <td>{{ $order->id }}</td>
          <td>{{ $order->user->name }}</td>
          <td>{{ ucfirst($order->status) }}</td>
          <td>Rs. {{ number_format($order->total,2) }}</td>
          <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
          <td>
            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-info btn-sm">View</a>
            <form method="POST" action="{{ route('admin.orders.update', $order->id) }}" style="display:inline">
              @csrf @method('PUT')
              <button class="btn btn-success btn-sm">Mark as Completed</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="mt-3">
  {{ $orders->links() }}
</div>
@endsection
