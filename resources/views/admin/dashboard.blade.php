@extends('admin.layouts.app')

@section('content')
<div class="dashboard-container" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px;">

    <h1 style="color: #334a85; margin-bottom: 20px;">Admin Dashboard</h1>

    <!-- Stats Cards -->
    <div class="stats-cards" style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 40px;">
        <div style="flex: 1; min-width: 200px; background: #334a85; color: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); text-align: center;">
            <h3>Products</h3>
            <p style="font-size: 24px; font-weight: bold;">{{ $productsCount }}</p>
        </div>
        <div style="flex: 1; min-width: 200px; background: #a6b7e2; color: #334a85; padding: 20px; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); text-align: center;">
            <h3>Orders</h3>
            <p style="font-size: 24px; font-weight: bold;">{{ $ordersCount }}</p>
        </div>
        <div style="flex: 1; min-width: 200px; background: #f0a500; color: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); text-align: center;">
            <h3>Users</h3>
            <p style="font-size: 24px; font-weight: bold;">{{ $usersCount }}</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="recent-orders" style="margin-bottom: 40px;">
        <h2 style="color: #334a85; margin-bottom: 15px;">Recent Orders</h2>
        <ul style="list-style: none; padding: 0;">
            @foreach($recentOrders as $order)
                <li style="background: #fff; margin-bottom: 10px; padding: 12px 16px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
                    <strong>#{{ $order->id }}</strong> — Rs. {{ number_format($order->total,2) }} — <em>{{ $order->created_at->diffForHumans() }}</em>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- Charts -->
    <div class="charts" style="display: flex; flex-wrap: wrap; gap: 40px;">
        <!-- Monthly Sales Chart -->
        <div style="flex: 2; min-width: 400px; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.05);">
            <h2 style="color: #334a85; margin-bottom: 20px;">Monthly Sales</h2>
            <canvas id="salesChart" width="400" height="200"></canvas>
        </div>

        <!-- Orders by Category Chart -->
        <div style="flex: 1; min-width: 300px; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.05);">
            <h2 style="color: #334a85; margin-bottom: 20px;">Orders by Category</h2>
            <canvas id="categoryChart" width="400" height="200"></canvas>
        </div>
    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const salesChart = new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: @json($months),
        datasets: [{
            label: 'Monthly Sales (Rs)',
            data: @json($salesData),
            borderColor: '#334a85',
            backgroundColor: 'rgba(51, 74, 133, 0.2)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#334a85',
            pointBorderColor: '#fff',
            pointRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

const categoryChart = new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: @json($categories),
        datasets: [{
            data: @json($categoryData),
            backgroundColor: ['#334a85','#a6b7e2','#f0a500','#f28b82','#6ab04c','#eb4d4b']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endsection
