@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h2 class="mb-4">Your Cart</h2>

    @if($items->count())
    <form action="{{ route('cart.update') }}" method="POST">
        @csrf
        <table class="table align-middle">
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
                    <td class="d-flex align-items-center">
                        <img src="{{ $item['product']->image && file_exists(public_path('storage/' . $item['product']->image)) 
                                    ? asset('storage/' . $item['product']->image) 
                                    : asset('assets/img/placeholder.png') }}" 
                             alt="{{ $item['product']->name }}" 
                             style="width:60px; height:60px; object-fit:cover;" class="me-3">
                        <span>{{ $item['product']->name }}</span>
                    </td>
                    <td>Rs. {{ number_format($item['product']->price, 2) }}</td>
                    <td>
                        <input type="number" name="quantities[{{ $item['product']->id }}]" value="{{ $item['quantity'] }}" min="1" class="form-control" style="width:80px;">
                    </td>
                    <td>Rs. {{ number_format($item['subtotal'], 2) }}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-item" data-id="{{ $item['product']->id }}">
                            Remove
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <h4>Total: Rs. {{ number_format($total, 2) }}</h4>
            <div>
                <button type="submit" class="btn btn-primary">Update Cart</button>
                <a href="{{ route('checkout.show') }}" class="btn btn-success">Proceed to Checkout</a>
            </div>
        </div>
    </form>
    @else
    <div class="text-center py-5">
        <h4 class="text-muted">Your cart is empty </h4>
        <p><a href="{{ route('shop') }}" class="btn btn-success mt-3">Continue Shopping</a></p>
    </div>
    @endif
</div>

<script>
document.querySelectorAll('.remove-item').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.getAttribute('data-id');

        fetch('{{ route("cart.remove") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(res => {
            if(res.ok) location.reload();
            else alert('Failed to remove item');
        })
        .catch(err => console.error(err));
    });
});
</script>

<style>
.table td, .table th {
    vertical-align: middle;
}

.cart-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}
.remove-item:hover {
    transform: translateY(-2px);
    transition: all 0.2s ease-in-out;
}
</style>
@endsection
