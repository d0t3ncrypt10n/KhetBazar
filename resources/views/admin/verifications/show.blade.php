@extends('layouts.app')
@section('title', 'Review KYC')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('admin.verifications.index') }}" class="text-sm text-gray-500 hover:text-emerald-600 mb-2 inline-flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Verifications
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Review KYC Document</h1>
    </div>

    {{-- Farmer Info --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="font-semibold text-gray-900 mb-4">Farmer Details</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-500 mb-1">Name</p>
                <p class="font-medium text-gray-900">{{ $verification->farmer->name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Email</p>
                <p class="text-sm text-gray-700">{{ $verification->farmer->email ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Phone</p>
                <p class="text-sm text-gray-700">{{ $verification->farmer->phone ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Location</p>
                <p class="text-sm text-gray-700">{{ $verification->farmer->city ?? '' }}, {{ $verification->farmer->state ?? '' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Account Status</p>
                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $verification->farmer->is_verified ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                    {{ $verification->farmer->is_verified ? 'Verified' : 'Unverified' }}
                </span>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Submitted</p>
                <p class="text-sm text-gray-700">{{ $verification->submitted_at->format('d M Y, h:i A') }}</p>
            </div>
        </div>
    </div>

    {{-- Document Details --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="font-semibold text-gray-900 mb-4">Document Details</h2>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-xs text-gray-500 mb-1">Document Type</p>
                <p class="font-medium text-gray-900">{{ ucfirst($verification->document_type) }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Document Number</p>
                <p class="font-mono font-medium text-gray-900">{{ $verification->document_number }}</p>
            </div>
        </div>

        {{-- Document Preview --}}
        @if($verification->document_path)
            <div>
                <p class="text-xs text-gray-500 mb-2">Uploaded Document</p>
                @if(in_array(pathinfo($verification->document_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                    <img src="{{ Storage::url($verification->document_path) }}" alt="Document" class="max-w-full rounded-lg border border-gray-200">
                @else
                    <div class="bg-gray-50 rounded-lg p-4 flex items-center gap-3">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        <a href="{{ Storage::url($verification->document_path) }}" target="_blank" class="text-emerald-600 font-medium text-sm hover:underline">View Document</a>
                    </div>
                @endif
            </div>
        @endif
    </div>

    {{-- Review Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-semibold text-gray-900 mb-4">Review Decision</h2>

        <form method="POST" action="{{ route('admin.verifications.update', $verification) }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Remarks (optional)</label>
                <textarea name="remarks" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm"
                    placeholder="Add any notes about this verification...">{{ old('remarks') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" name="action" value="approve" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition-colors">
                    Approve
                </button>
                <button type="submit" name="action" value="reject" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg transition-colors">
                    Reject
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
