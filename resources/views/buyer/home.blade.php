@extends('layouts.app')
@section('title', 'Browse Listings')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Hero Section --}}
    <div class="gradient-bg rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Fresh from Farm to Your Table</h1>
        <p class="text-emerald-100 text-lg mb-6">Browse quality produce directly from verified farmers across India</p>
        <a href="{{ route('search') }}" class="inline-flex items-center bg-white text-emerald-700 px-6 py-3 rounded-lg font-semibold hover:bg-emerald-50 transition-colors shadow-lg">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Search Products
        </a>
    </div>

    {{-- Category Filter Pills --}}
    @if(isset($categories) && $categories->count())
    <div class="mb-6 overflow-x-auto">
        <div class="flex gap-2 pb-2">
            <a href="{{ route('home') }}" class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-medium bg-emerald-600 text-white">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('search', ['category_id' => $cat->id]) }}" class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-emerald-100 hover:text-emerald-700 transition-colors">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Listings Grid --}}
    @if($listings->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($listings as $product)
                <a href="{{ route('listings.show', $product) }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden card-hover block">
                    {{-- Image --}}
                    <div class="aspect-square bg-gray-100 relative overflow-hidden">
                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                        @if($product->is_active)
                            <span class="absolute top-2 left-2 bg-emerald-500 text-white text-xs px-2 py-1 rounded-full">Active</span>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <h3 class="font-semibold text-gray-900 line-clamp-1">{{ $product->title }}</h3>
                            @if($product->farmer && $product->farmer->is_verified)
                                <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            @endif
                        </div>

                        <p class="text-xs text-gray-500 mb-3">{{ $product->category->name ?? 'Uncategorized' }} · {{ $product->city }}, {{ $product->state }}</p>

                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-lg font-bold text-emerald-700">₹{{ number_format($product->price_per_unit, 2) }}</span>
                                <span class="text-sm text-gray-500">/{{ $product->unit }}</span>
                            </div>
                            <span class="text-xs text-gray-400">Min: {{ $product->min_order_quantity }} {{ $product->unit }}</span>
                        </div>

                        @if($product->farmer)
                            <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center">
                                    <span class="text-xs font-semibold text-emerald-700">{{ substr($product->farmer->name, 0, 1) }}</span>
                                </div>
                                <span class="text-xs text-gray-600">{{ $product->farmer->name }}</span>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $listings->links() }}
        </div>
    @else
        <div class="text-center py-16">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No listings found</h3>
            <p class="text-gray-500 mb-6">Be the first to list your produce!</p>
            <a href="{{ route('register') }}" class="inline-flex items-center gradient-bg text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">Get Started</a>
        </div>
    @endif
</div>
@endsection
