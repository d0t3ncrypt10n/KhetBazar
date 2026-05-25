@extends('layouts.app')
@section('title', $product->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="mb-6">
        <ol class="flex items-center gap-2 text-sm text-gray-500">
            <li><a href="{{ route('home') }}" class="hover:text-emerald-600">Home</a></li>
            <li>/</li>
            <li><a href="{{ route('search') }}" class="hover:text-emerald-600">Browse</a></li>
            <li>/</li>
            <li class="text-gray-900 font-medium truncate">{{ $product->title }}</li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Image Gallery --}}
        <div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                @if($product->images && count($product->images))
                    <div class="aspect-square">
                        <img id="main-image" src="{{ Storage::url($product->images[0]) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                    </div>
                    @if(count($product->images) > 1)
                        <div class="p-4 flex gap-2 overflow-x-auto">
                            @foreach($product->images as $index => $img)
                                <button onclick="document.getElementById('main-image').src='{{ Storage::url($img) }}'" class="w-20 h-20 rounded-lg overflow-hidden border-2 {{ $index === 0 ? 'border-emerald-500' : 'border-gray-200 hover:border-gray-300' }} flex-shrink-0">
                                    <img src="{{ Storage::url($img) }}" alt="" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="aspect-square">
                        <img id="main-image" src="{{ $product->primary_image_url }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                    </div>
                @endif
            </div>

            {{-- Farmer Info Card --}}
            @if($product->farmer)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-6">
                    <h3 class="font-semibold text-gray-900 mb-4">About the Farmer</h3>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-14 h-14 rounded-full bg-emerald-100 flex items-center justify-center">
                            <span class="text-xl font-bold text-emerald-700">{{ substr($product->farmer->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="font-semibold text-gray-900">{{ $product->farmer->name }}</h4>
                                @if($product->farmer->is_verified)
                                    <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                @endif
                            </div>
                            <p class="text-sm text-gray-500">{{ $product->farmer->city }}, {{ $product->farmer->state }}</p>
                        </div>
                    </div>
                    @if($product->farmer->upi_id || $product->farmer->bank_details)
                        <div class="text-sm text-gray-600 bg-gray-50 rounded-lg p-3">
                            <p class="font-medium text-gray-700 mb-1">Payment Details</p>
                            @if($product->farmer->upi_id)
                                <p>UPI: {{ $product->farmer->upi_id }}</p>
                            @endif
                            @if($product->farmer->bank_details)
                                <p class="text-xs mt-1">{{ $product->farmer->bank_details }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            @endif

            {{-- Reviews --}}
            @if(isset($farmerReviews) && $farmerReviews->count())
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Farmer Reviews</h3>
                    <div class="space-y-4">
                        @foreach($farmerReviews as $review)
                            <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="flex text-yellow-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <span class="text-sm text-gray-500">{{ $review->reviewer->name ?? 'Anonymous' }}</span>
                                </div>
                                @if($review->comment)
                                    <p class="text-sm text-gray-600">{{ $review->comment }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Product Details & Order Form --}}
        <div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-sm text-emerald-600 font-medium bg-emerald-50 px-2 py-1 rounded">{{ $product->category->name ?? 'Uncategorized' }}</span>
                    @if($product->farmer && $product->farmer->is_verified)
                        <span class="text-sm text-blue-600 font-medium bg-blue-50 px-2 py-1 rounded">Verified Farmer</span>
                    @endif
                </div>

                <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $product->title }}</h1>

                <div class="flex items-baseline gap-3 mb-6">
                    <span class="text-3xl font-bold text-emerald-700">₹{{ number_format($product->price_per_unit, 2) }}</span>
                    <span class="text-lg text-gray-500">per {{ $product->unit }}</span>
                </div>

                {{-- Key Details --}}
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs text-gray-500 mb-1">Available Quantity</p>
                        <p class="font-semibold text-gray-900">{{ $product->quantity }} {{ $product->unit }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs text-gray-500 mb-1">Min. Order</p>
                        <p class="font-semibold text-gray-900">{{ $product->min_order_quantity }} {{ $product->unit }}</p>
                    </div>
                    @if($product->harvest_date)
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs text-gray-500 mb-1">Harvest Date</p>
                        <p class="font-semibold text-gray-900">{{ $product->harvest_date->format('d M Y') }}</p>
                    </div>
                    @endif
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs text-gray-500 mb-1">Location</p>
                        <p class="font-semibold text-gray-900">{{ $product->city }}, {{ $product->state }}</p>
                    </div>
                </div>

                @if($product->description)
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-900 mb-2">Description</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ $product->description }}</p>
                    </div>
                @endif

                {{-- Order Form --}}
                @auth
                    @if(auth()->user()->isBuyer())
                        <form method="POST" action="{{ route('buyer.orders.store') }}" class="space-y-4" id="order-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity ({{ $product->unit }})</label>
                                <input type="number" name="quantity" id="order-qty" value="{{ old('quantity', $product->min_order_quantity) }}" min="{{ $product->min_order_quantity }}" max="{{ $product->quantity }}" step="0.01" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <p class="text-xs text-gray-500 mt-1">Max available: {{ $product->quantity }} {{ $product->unit }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Address</label>
                                <textarea name="delivery_address" rows="3" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm" placeholder="Enter your complete delivery address">{{ old('delivery_address', auth()->user()->address ? auth()->user()->address . ', ' . auth()->user()->city . ', ' . auth()->user()->state : '') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optional)</label>
                                <textarea name="notes" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm" placeholder="Any special instructions...">{{ old('notes') }}</textarea>
                            </div>

                            <div class="bg-emerald-50 rounded-lg p-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700 font-medium">Total Price:</span>
                                    <span class="text-xl font-bold text-emerald-700" id="total-price">₹0.00</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Price will be confirmed by the farmer</p>
                            </div>

                            <button type="submit" class="w-full gradient-bg text-white font-bold py-3 rounded-lg hover:opacity-90 transition-opacity shadow-lg text-lg">
                                Place Order
                            </button>
                        </form>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const qtyInput = document.getElementById('order-qty');
                                const price = {{ $product->price_per_unit }};
                                const totalEl = document.getElementById('total-price');

                                function updateTotal() {
                                    const qty = parseFloat(qtyInput.value) || 0;
                                    const total = qty * price;
                                    totalEl.textContent = '₹' + total.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                                }

                                qtyInput.addEventListener('input', updateTotal);
                                updateTotal();
                            });
                        </script>
                    @elseif(auth()->user()->isFarmer())
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <p class="text-blue-700 text-sm">Farmers cannot place orders. Switch to a buyer account to purchase.</p>
                        </div>
                    @endif
                @else
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-700 text-sm mb-3">Please login to place an order.</p>
                        <a href="{{ route('login') }}" class="block w-full gradient-bg text-white font-semibold py-3 rounded-lg hover:opacity-90 transition-opacity text-center">Login to Order</a>
                        <p class="text-center text-sm text-gray-500 mt-2">Don't have an account? <a href="{{ route('register') }}" class="text-emerald-600 font-medium hover:underline">Register</a></p>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
