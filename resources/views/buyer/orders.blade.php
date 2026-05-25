@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Orders</h1>
            <p class="text-gray-500 text-sm mt-1">Track and manage your purchases</p>
        </div>
        <a href="{{ route('home') }}" class="gradient-bg text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition-opacity">
            Browse More
        </a>
    </div>

    @if($orders->count())
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                    <div class="p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                            <div>
                                <div class="flex items-center gap-3 mb-1">
                                    <h3 class="font-semibold text-gray-900">{{ $order->product->title ?? 'Product' }}</h3>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full status-{{ $order->status->value }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->status->value)) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500">Order #{{ $order->id }} · {{ $order->created_at->format('d M Y, h:i A') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-bold text-emerald-700">₹{{ number_format($order->total_price, 2) }}</p>
                                <p class="text-sm text-gray-500">{{ $order->quantity }} {{ $order->product->unit ?? 'units' }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Farmer</p>
                                <p class="text-sm font-medium text-gray-900">{{ $order->farmer->name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Price/Unit</p>
                                <p class="text-sm font-medium text-gray-900">₹{{ number_format($order->price_per_unit, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
                                <p class="text-sm text-gray-700 line-clamp-1">{{ $order->delivery_address }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 pt-4 border-t border-gray-100">
                            <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                                View Details
                            </a>

                            @if($order->status->value === 'pending')
                                <form method="POST" action="{{ route('orders.cancel', $order) }}" class="inline">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Are you sure you want to cancel this order?')" class="inline-flex items-center px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-medium rounded-lg transition-colors">
                                        Cancel Order
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-xl shadow-sm border border-gray-100">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No orders yet</h3>
            <p class="text-gray-500 mb-6">Start browsing and place your first order!</p>
            <a href="{{ route('home') }}" class="inline-flex gradient-bg text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">Browse Products</a>
        </div>
    @endif
</div>
@endsection
