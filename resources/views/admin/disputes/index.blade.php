@extends('layouts.app')
@section('title', 'Disputes')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Disputes</h1>
            <p class="text-gray-500 text-sm mt-1">Review and resolve order disputes</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
            Back to Dashboard
        </a>
    </div>

    @if($disputes->count())
        <div class="space-y-4">
            @foreach($disputes as $dispute)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                            <div>
                                <div class="flex items-center gap-3 mb-1">
                                    <h3 class="font-semibold text-gray-900">Dispute #{{ $dispute->id }}</h3>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        @if($dispute->status->value === 'open') bg-red-100 text-red-800
                                        @elseif($dispute->status->value === 'under_review') bg-amber-100 text-amber-800
                                        @elseif($dispute->status->value === 'resolved') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-600
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $dispute->status->value)) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500">Order #{{ $dispute->order_id }} · Raised {{ $dispute->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Product</p>
                                <p class="text-sm font-medium text-gray-900">{{ $dispute->order->product->title ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Raised By</p>
                                <p class="text-sm font-medium text-gray-900">{{ $dispute->raisedBy->name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Against</p>
                                <p class="text-sm font-medium text-gray-900">{{ $dispute->against->name ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4 mb-4">
                            <div class="grid grid-cols-2 gap-4 mb-3">
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">Reason</p>
                                    <p class="text-sm font-medium text-gray-900">{{ str_replace('_', ' ', ucfirst($dispute->reason)) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">Order Amount</p>
                                    <p class="text-sm font-semibold text-emerald-700">₹{{ number_format($dispute->order->total_price ?? 0, 2) }}</p>
                                </div>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Description</p>
                                <p class="text-sm text-gray-700">{{ $dispute->description }}</p>
                            </div>
                        </div>

                        @if($dispute->resolution_notes)
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                                <p class="text-xs text-green-600 font-medium mb-1">Resolution Notes</p>
                                <p class="text-sm text-green-700">{{ $dispute->resolution_notes }}</p>
                            </div>
                        @endif

                        {{-- Admin Actions --}}
                        @if(!in_array($dispute->status->value, ['resolved', 'closed']))
                            <form method="POST" action="{{ route('api.disputes.update', $dispute) }}" class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-100">
                                @csrf
                                @method('PATCH')
                                <div class="flex-1">
                                    <input type="text" name="resolution_notes" placeholder="Resolution notes..."
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                                </div>
                                <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 text-sm">
                                    <option value="under_review" {{ $dispute->status->value === 'open' ? '' : 'selected' }}>Under Review</option>
                                    <option value="resolved">Resolved</option>
                                    <option value="closed">Closed</option>
                                </select>
                                <button type="submit" class="gradient-bg text-white font-medium px-4 py-2 rounded-lg hover:opacity-90 text-sm">
                                    Update
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $disputes->links() }}
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-xl shadow-sm border border-gray-100">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No disputes</h3>
            <p class="text-gray-500">No disputes have been raised.</p>
        </div>
    @endif
</div>
@endsection
