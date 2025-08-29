@extends('admin.layouts.app')

@section('content')
  <h1>Admin Dashboard</h1>
  <div class="admin-stats">
    <div>Products: {{ $productsCount }}</div>
    <div>Orders: {{ $ordersCount }}</div>
    <div>Users: {{ $usersCount }}</div>
  </div>
@endsection
