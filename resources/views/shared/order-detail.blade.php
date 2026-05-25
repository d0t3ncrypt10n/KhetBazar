{{-- Shared Order Detail View --}}
{{-- Used by both buyer and farmer order detail pages --}}
@extends('layouts.app')
@section('title', 'Order #' . $order->id)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="mb-6">
        <ol class="flex items-center gap-2 text-sm text-gray-500">
            <li><a href="{{ route('home') }}" class="hover:text-emerald-600">Home</a></li>
            <li>/</li>
            <li class="text-gray-900 font-medium">Order #{{ $order->id }}</li>
        </ol>
    </nav>

    {{-- Order Header --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Order #{{ $order->id }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->format('d M Y, h:i A') }}</p>
            </div>
            <span class="px-3 py-1.5 text-sm font-medium rounded-full status-{{ $order->status->value }}">
                {{ ucfirst(str_replace('_', ' ', $order->status->value)) }}
            </span>
        </div>

        {{-- Status Timeline --}}
        @php
            $steps = ['pending' => 'Pending', 'accepted' => 'Accepted', 'delivered' => 'Delivered'];
            $currentIndex = array_search($order->status->value, array_keys($steps));
            if ($currentIndex === false) $currentIndex = -1;
        @endphp
        <div class="flex items-center justify-between mb-6">
            @foreach($steps as $key => $label)
                @php $stepIndex = array_search($key, array_keys($steps)); $isCompleted = $stepIndex <= $currentIndex; @endphp
                <div class="flex flex-col items-center flex-1">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $isCompleted ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-400' }}">
                        @if($isCompleted)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        @else
                            <span class="text-xs font-bold">{{ $stepIndex + 1 }}</span>
                        @endif
                    </div>
                    <span class="text-xs mt-2 {{ $isCompleted ? 'text-emerald-600 font-medium' : 'text-gray-400' }}">{{ $label }}</span>
                </div>
                @if(!$loop->last)
                    <div class="h-0.5 flex-1 {{ $isCompleted ? 'bg-emerald-500' : 'bg-gray-200' }} mb-4 mx-1"></div>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Order Details - Three cards in a row --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        {{-- Product Details --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Product</h3>
            <div class="flex gap-4">
                @if($order->product)
                    <img src="{{ $order->product->primary_image_url }}" alt="" class="w-20 h-20 rounded-lg object-cover">
                @else
                    <div class="w-20 h-20 rounded-lg bg-emerald-50 flex items-center justify-center">
                        <svg class="w-8 h-8 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945"/></svg>
                    </div>
                @endif
                <div>
                    <h4 class="font-medium text-gray-900">{{ $order->product->title ?? 'Product' }}</h4>
                    <p class="text-sm text-gray-500">{{ $order->quantity }} {{ $order->product->unit ?? '' }} @ ₹{{ number_format($order->price_per_unit, 2) }}/{{ $order->product->unit ?? '' }}</p>
                    <p class="text-lg font-bold text-emerald-700 mt-1">₹{{ number_format($order->total_price, 2) }}</p>
                </div>
            </div>
        </div>

        {{-- Parties --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Parties</h3>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center">
                        <span class="text-xs font-semibold text-emerald-700">{{ substr($order->farmer->name ?? 'F', 0, 1) }}</span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Farmer</p>
                        <p class="text-sm font-medium text-gray-900">{{ $order->farmer->name ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                        <span class="text-xs font-semibold text-blue-700">{{ substr($order->buyer->name ?? 'B', 0, 1) }}</span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Buyer</p>
                        <p class="text-sm font-medium text-gray-900">{{ $order->buyer->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Delivery --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Delivery</h3>
            <p class="text-gray-700">{{ $order->delivery_address }}</p>
            @if($order->notes)
                <p class="text-sm text-gray-500 mt-2"><strong>Notes:</strong> {{ $order->notes }}</p>
            @endif
        </div>
    </div>

    {{-- Dispute --}}
    @if($order->dispute)
        <div class="bg-orange-50 border border-orange-200 rounded-xl p-6">
            <h3 class="font-semibold text-orange-800 mb-2">Dispute</h3>
            <p class="text-sm text-orange-700 mb-1"><strong>Reason:</strong> {{ str_replace('_', ' ', $order->dispute->reason) }}</p>
            <p class="text-sm text-orange-600"><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $order->dispute->status->value)) }}</p>
        </div>
    @endif
</div>
@endsection
