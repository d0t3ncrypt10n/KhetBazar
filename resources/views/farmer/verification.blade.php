@extends('layouts.app')
@section('title', 'KYC Verification')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">KYC Verification</h1>
        <p class="text-gray-500 text-sm mt-1">Submit your identity documents to become a verified farmer</p>
    </div>

    {{-- Current Status --}}
    @if(isset($verification) && $verification)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <h2 class="font-semibold text-gray-900 mb-4">Your Verification Status</h2>
            <div class="flex items-start gap-4">
                @if($verification->status->value === 'pending')
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-amber-800 mb-1">Verification Pending</p>
                        <p class="text-sm text-amber-700">Your documents are under review. This typically takes 1-2 business days.</p>
                        <div class="mt-3 text-xs text-amber-600">
                            <p><strong>Document:</strong> {{ ucfirst($verification->document_type) }}</p>
                            <p><strong>Submitted:</strong> {{ $verification->submitted_at->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>
                @elseif($verification->status->value === 'approved')
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-green-800 mb-1">Verification Approved</p>
                        <p class="text-sm text-green-700">Your account has been verified. You can now list products for sale.</p>
                        <p class="text-xs text-green-600 mt-1">Approved on: {{ $verification->reviewed_at?->format('d M Y') }}</p>
                    </div>
                @elseif($verification->status->value === 'rejected')
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-red-800 mb-1">Verification Rejected</p>
                        <p class="text-sm text-red-700">{{ $verification->remarks ?? 'Your documents were rejected. Please resubmit.' }}</p>
                        <p class="text-xs text-red-600 mt-1">Reviewed on: {{ $verification->reviewed_at?->format('d M Y') }}</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Verified farmers see no form --}}
    @if(auth()->user()->is_verified)
        <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
            <svg class="w-12 h-12 text-green-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            <h3 class="font-semibold text-green-800 mb-2">You are a Verified Farmer</h3>
            <p class="text-green-700 text-sm">Your account is verified. You can list products and receive orders.</p>
        </div>
    @elseif(!isset($verification) || !$verification || $verification->status->value === 'rejected')
        {{-- KYC Submission Form --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="font-semibold text-gray-900 mb-4">Submit KYC Documents</h2>

            <form method="POST" action="{{ route('farmer.verification.submit') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Document Type *</label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach(['aadhaar' => 'Aadhaar Card', 'pan' => 'PAN Card', 'kisan_card' => 'Kisan Card'] as $value => $label)
                            <label class="relative cursor-pointer">
                                <input type="radio" name="document_type" value="{{ $value }}" {{ old('document_type') === $value ? 'checked' : '' }} class="peer sr-only" required>
                                <div class="border-2 border-gray-200 rounded-xl p-4 text-center transition-all peer-checked:border-emerald-500 peer-checked:bg-emerald-50 hover:border-emerald-300">
                                    <div class="text-sm font-medium text-gray-800">{{ $label }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('document_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Document Number *</label>
                    <input type="text" name="document_number" value="{{ old('document_number') }}" required maxlength="50"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                        placeholder="Enter document number (e.g., XXXX XXXX XXXX)">
                    @error('document_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Document *</label>
                    <input type="file" name="document" required accept="image/*,.pdf"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                    <p class="text-xs text-gray-500 mt-1">Upload a clear image or PDF of your document (max 2MB)</p>
                    @error('document') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-700">
                        <strong>Note:</strong> By submitting these documents, you confirm that all information provided is accurate.
                        Verification typically takes 1-2 business days.
                    </p>
                </div>

                <button type="submit" class="w-full gradient-bg text-white font-semibold py-3 rounded-lg hover:opacity-90 transition-opacity shadow-lg">
                    Submit for Verification
                </button>
            </form>
        </div>
    @endif

    {{-- Info Box --}}
    <div class="mt-6 bg-gray-50 rounded-xl p-6">
        <h3 class="font-semibold text-gray-900 mb-3">Why Verify?</h3>
        <ul class="space-y-2 text-sm text-gray-600">
            <li class="flex items-start gap-2">
                <svg class="w-4 h-4 text-emerald-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Build trust with buyers by displaying a verified badge
            </li>
            <li class="flex items-start gap-2">
                <svg class="w-4 h-4 text-emerald-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Unlock the ability to list products for sale
            </li>
            <li class="flex items-start gap-2">
                <svg class="w-4 h-4 text-emerald-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Appear higher in search results
            </li>
        </ul>
    </div>
</div>
@endsection
