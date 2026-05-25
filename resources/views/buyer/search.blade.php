@extends('layouts.app')
@section('title', 'Search Listings')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Filters Sidebar --}}
        <aside class="lg:w-72 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
                <h2 class="font-bold text-gray-900 mb-4">Filters</h2>

                <form method="GET" action="{{ route('search') }}" class="space-y-4">
                    {{-- Search --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>

                    {{-- Category --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                            <option value="">All Categories</option>
                            @foreach($categories ?? [] as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Price Range --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price Range</label>
                        <div class="flex gap-2 items-center">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min"
                                class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                            <span class="text-gray-400">—</span>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max"
                                class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                        </div>
                    </div>

                    {{-- Location --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">City</label>
                        <input type="text" name="city" value="{{ request('city') }}" placeholder="Enter city"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <input type="text" name="state" value="{{ request('state') }}" placeholder="Enter state"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>

                    {{-- Unit --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                        <select name="unit" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                            <option value="">Any Unit</option>
                            @foreach(['kg', 'quintal', 'ton', 'dozen', 'piece'] as $u)
                                <option value="{{ $u }}" {{ request('unit') == $u ? 'selected' : '' }}>{{ $u }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sort --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                        <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 gradient-bg text-white font-medium py-2 rounded-lg hover:opacity-90 transition-opacity text-sm">Apply</button>
                        <a href="{{ route('search') }}" class="flex-1 border border-gray-300 text-gray-700 font-medium py-2 rounded-lg hover:bg-gray-50 transition-colors text-sm text-center">Clear</a>
                    </div>
                </form>
            </div>
        </aside>

        {{-- Results --}}
        <main class="flex-1">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-xl font-bold text-gray-900">
                    @if(request('q'))
                        Results for "{{ request('q') }}"
                    @else
                        Browse Listings
                    @endif
                </h1>
                <span class="text-sm text-gray-500">{{ method_exists($listings, 'total') ? $listings->total() : $listings->count() }} results</span>
            </div>

            @if($listings->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($listings as $product)
                        <a href="{{ route('listings.show', $product) }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden card-hover block">
                            <div class="aspect-square bg-gray-100 relative overflow-hidden">
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                                <span class="absolute top-2 left-2 bg-emerald-500 text-white text-xs px-2 py-1 rounded-full">{{ $product->category->name ?? '' }}</span>
                            </div>

                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 line-clamp-1 mb-1">{{ $product->title }}</h3>
                                <p class="text-xs text-gray-500 mb-3">{{ $product->city }}, {{ $product->state }}</p>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-lg font-bold text-emerald-700">₹{{ number_format($product->price_per_unit, 2) }}</span>
                                        <span class="text-sm text-gray-500">/{{ $product->unit }}</span>
                                    </div>
                                    <span class="text-xs text-gray-400">Avail: {{ $product->quantity }} {{ $product->unit }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $listings->withQueryString()->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No products found</h3>
                    <p class="text-gray-500">Try adjusting your filters or search terms.</p>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
