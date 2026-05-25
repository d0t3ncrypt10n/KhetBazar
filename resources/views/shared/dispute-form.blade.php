{{-- Dispute Form Partial --}}
{{-- Usage: @include('shared.dispute-form', ['orderId' => $order->id]) --}}
<div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mt-3">
    <h4 class="font-medium text-orange-800 mb-3 text-sm">Raise a Dispute</h4>
    <form method="POST" action="{{ route('disputes.store') }}" class="space-y-3">
        @csrf
        <input type="hidden" name="order_id" value="{{ $orderId }}">

        <div>
            <label class="block text-xs text-orange-700 mb-1">Reason</label>
            <select name="reason" required class="w-full px-3 py-2 border border-orange-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm bg-white">
                <option value="payment_issue">Payment Issue</option>
                <option value="quality_issue">Quality Issue</option>
                <option value="delivery_issue">Delivery Issue</option>
                <option value="fraud">Fraud</option>
                <option value="other">Other</option>
            </select>
        </div>

        <div>
            <label class="block text-xs text-orange-700 mb-1">Description</label>
            <textarea name="description" rows="3" required minlength="10" class="w-full px-3 py-2 border border-orange-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm bg-white" placeholder="Describe the issue in detail..."></textarea>
        </div>

        <button type="submit" class="w-full bg-orange-600 text-white font-medium py-2 rounded-lg hover:bg-orange-700 transition-colors text-sm">
            Submit Dispute
        </button>
    </form>
</div>
