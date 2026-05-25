@extends('layouts.app')
@section('title', 'Incoming Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Incoming Orders</h1>
            <p class="text-gray-500 text-sm mt-1">Manage orders from buyers</p>
        </div>
        <a href="{{ route('farmer.dashboard') }}" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
            Back to Dashboard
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
                                    <h3 class="font-semibold text-gray-900">Order #{{ $order->id }}</h3>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full status-{{ $order->status->value }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->status->value)) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-bold text-emerald-700">₹{{ number_format($order->total_price, 2) }}</p>
                                <p class="text-sm text-gray-500">{{ $order->quantity }} {{ $order->product->unit ?? '' }}</p>
                            </div>
                        </div>

                        {{-- Product & Buyer --}}
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Product</p>
                                <p class="text-sm font-medium text-gray-900">{{ $order->product->title ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Buyer</p>
                                <p class="text-sm font-medium text-gray-900">{{ $order->buyer->name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Price/Unit</p>
                                <p class="text-sm font-medium text-gray-900">₹{{ number_format($order->price_per_unit, 2) }}/{{ $order->product->unit ?? '' }}</p>
                            </div>
                        </div>

                        {{-- Delivery Address --}}
                        <div class="bg-gray-50 rounded-lg p-3 mb-4">
                            <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
                            <p class="text-sm text-gray-700">{{ $order->delivery_address }}</p>
                            @if($order->notes)
                                <p class="text-xs text-gray-500 mt-1"><strong>Notes:</strong> {{ $order->notes }}</p>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-wrap gap-2 pt-4 border-t border-gray-100">
                            <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                                View Details
                            </a>

                            @if($order->status->value === 'pending')
                                <form method="POST" action="{{ route('farmer.orders.accept', $order) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors">
                                        Accept Order
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('orders.cancel', $order) }}" class="inline">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Reject this order?')" class="inline-flex items-center px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-medium rounded-lg transition-colors">
                                        Reject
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
            <p class="text-gray-500">Orders from buyers will appear here.</p>
        </div>
    @endif
</div>
@endsection
