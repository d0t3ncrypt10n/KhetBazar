{{-- Review Form Partial --}}
{{-- Usage: @include('shared.review-form', ['orderId' => $order->id, 'revieweeId' => $order->farmer_id]) --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mt-3">
    <h4 class="font-medium text-gray-900 mb-3 text-sm">Leave a Review</h4>
    <form method="POST" action="{{ route('reviews.store') }}" class="space-y-3">
        @csrf
        <input type="hidden" name="order_id" value="{{ $orderId }}">

        {{-- Star Rating --}}
        <div>
            <label class="block text-xs text-gray-500 mb-1">Rating</label>
            <div class="flex gap-1" id="rating-stars-{{ $orderId }}">
                @for($i = 1; $i <= 5; $i++)
                    <button type="button" onclick="setRating({{ $i }}, {{ $orderId }})" class="star-btn text-gray-300 hover:text-yellow-400 transition-colors">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </button>
                @endfor
                <input type="hidden" name="rating" id="rating-input-{{ $orderId }}" value="">
            </div>
        </div>

        <div>
            <label class="block text-xs text-gray-500 mb-1">Comment (optional)</label>
            <textarea name="comment" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm" placeholder="Share your experience..."></textarea>
        </div>

        <button type="submit" class="w-full bg-emerald-600 text-white font-medium py-2 rounded-lg hover:bg-emerald-700 transition-colors text-sm">
            Submit Review
        </button>
    </form>
</div>

<script>
function setRating(rating, orderId) {
    const container = document.getElementById('rating-stars-' + orderId);
    const input = document.getElementById('rating-input-' + orderId);
    const stars = container.querySelectorAll('.star-btn');
    input.value = rating;
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('text-gray-300');
            star.classList.add('text-yellow-400');
        } else {
            star.classList.remove('text-yellow-400');
            star.classList.add('text-gray-300');
        }
    });
}
</script>
