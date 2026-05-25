@extends('layouts.app')
@section('title', 'Order #' . $order->id)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="mb-6">
        <ol class="flex items-center gap-2 text-sm text-gray-500">
            <li><a href="{{ route('buyer.orders') }}" class="hover:text-emerald-600">My Orders</a></li>
            <li>/</li>
            <li class="text-gray-900 font-medium">Order #{{ $order->id }}</li>
        </ol>
    </nav>

    {{-- Order Header --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Order #{{ $order->id }}</h1>
                <p class="text-sm text-gray-500 mt-1">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1.5 text-sm font-medium rounded-full status-{{ $order->status->value }}">
                    {{ ucfirst(str_replace('_', ' ', $order->status->value)) }}
                </span>
            </div>
        </div>

        {{-- Status Timeline --}}
        <div class="mb-6">
            <h3 class="font-semibold text-gray-900 mb-4">Order Status</h3>
            <div class="flex items-center justify-between">
                @php
                    $steps = ['pending' => 'Pending', 'accepted' => 'Accepted', 'delivered' => 'Delivered'];
                    $currentIndex = array_search($order->status->value, array_keys($steps));
                    if ($currentIndex === false) $currentIndex = -1;
                @endphp
                @foreach($steps as $key => $label)
                    @php
                        $stepIndex = array_search($key, array_keys($steps));
                        $isCompleted = $stepIndex <= $currentIndex;
                        $isCurrent = $stepIndex === $currentIndex;
                    @endphp
                    <div class="flex flex-col items-center flex-1">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $isCompleted ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-400' }} {{ $isCurrent ? 'ring-2 ring-emerald-300 ring-offset-2' : '' }}">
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
    </div>

    {{-- Order Details - Three cards in a row --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        {{-- Product Info --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Product Details</h3>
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

        {{-- Farmer Info --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Farmer</h3>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">
                    <span class="font-semibold text-emerald-700">{{ substr($order->farmer->name ?? 'F', 0, 1) }}</span>
                </div>
                <div>
                    <p class="font-medium text-gray-900">{{ $order->farmer->name ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">{{ $order->farmer->city ?? '' }}, {{ $order->farmer->state ?? '' }}</p>
                </div>
            </div>
        </div>

        {{-- Delivery Address --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Delivery Address</h3>
            <p class="text-gray-700">{{ $order->delivery_address }}</p>
            @if($order->notes)
                <p class="text-sm text-gray-500 mt-3"><strong>Notes:</strong> {{ $order->notes }}</p>
            @endif
        </div>
    </div>

    {{-- Actions & Additional Info --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Actions (only for buyer) --}}
        @if(auth()->check() && auth()->user()->id === $order->buyer_id)
            @php
                $hasActions = in_array($order->status->value, ['accepted', 'pending']) ||
                              ($order->status->value === 'delivered' && !$order->dispute) ||
                              (($order->status->value === 'delivered' || $order->status->value === 'disputed') && !$order->reviews->where('reviewer_id', auth()->id())->first()) ||
                              $order->status->value === 'cancelled';
            @endphp
            @if($hasActions)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Actions</h3>

                    @if($order->status->value === 'delivered' && !$order->dispute)
                        <form method="POST" action="{{ route('disputes.store') }}" class="mb-3">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="reason" value="other">
                            <input type="hidden" name="description" value="Issue with delivered order">
                            <button type="submit" onclick="return confirm('Raise a dispute on this order?')" class="w-full border border-red-300 text-red-700 font-medium py-2.5 rounded-lg hover:bg-red-50 transition-colors text-sm">
                                Report Issue
                            </button>
                        </form>
                    @endif

                    {{-- Review Form --}}
                    @if(($order->status->value === 'delivered' || $order->status->value === 'disputed'))
                        @php $buyerReview = $order->reviews->where('reviewer_id', auth()->id())->first(); @endphp
                        @if(!$buyerReview)
                            @include('shared.review-form', ['orderId' => $order->id, 'revieweeId' => $order->farmer_id])
                        @else
                            <div class="bg-green-50 border border-green-200 rounded-lg p-3 text-sm text-green-700">
                                You have already reviewed this order.
                            </div>
                        @endif
                    @endif

                    {{-- Cancel --}}
                    @if(in_array($order->status->value, ['pending', 'accepted']))
                        <form method="POST" action="{{ route('orders.cancel', $order) }}">
                            @csrf
                            <div class="mb-3">
                                <textarea name="cancellation_reason" rows="2" placeholder="Reason for cancellation (optional)" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm"></textarea>
                            </div>
                            <button type="submit" onclick="return confirm('Are you sure you want to cancel this order?')"
                                class="w-full border border-red-300 text-red-700 font-medium py-2.5 rounded-lg hover:bg-red-50 transition-colors">
                                Cancel Order
                            </button>
                        </form>
                    @endif

                    {{-- Cancellation Notice --}}
                    @if($order->status->value === 'cancelled')
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <p class="font-medium text-red-800 mb-1">Order Cancelled</p>
                            @if($order->cancellation_reason)
                                <p class="text-sm text-red-600">{{ $order->cancellation_reason }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        @endif

        {{-- Dispute --}}
        @if($order->dispute)
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-6">
                <h3 class="font-semibold text-orange-800 mb-2">Dispute Raised</h3>
                <p class="text-sm text-orange-700 mb-2">Reason: {{ str_replace('_', ' ', $order->dispute->reason) }}</p>
                <p class="text-sm text-orange-600">Status: {{ ucfirst(str_replace('_', ' ', $order->dispute->status->value)) }}</p>
            </div>
        @endif

        {{-- Reviews --}}
        @if($order->reviews->count())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Reviews</h3>
                @foreach($order->reviews as $review)
                    <div class="border-b border-gray-100 pb-3 mb-3 last:border-0 last:pb-0 last:mb-0">
                        <div class="flex items-center gap-2 mb-1">
                            <div class="flex text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-3 h-3 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-500">{{ $review->reviewer->name ?? 'Anonymous' }}</span>
                        </div>
                        @if($review->comment)
                            <p class="text-sm text-gray-600">{{ $review->comment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
