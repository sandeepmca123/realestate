<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Agent Payment History
            </h1>
        </div>

        <div class="bg-white rounded-2xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-black text-white">
                        <tr>
                            <th class="px-6 py-4 text-left">Agent</th>
                            <th class="px-6 py-4 text-left">Payment ID</th>
                            <th class="px-6 py-4 text-left">Amount</th>
                            <th class="px-6 py-4 text-left">Payment Method</th>
                            <th class="px-6 py-4 text-left">Status</th>
                            <th class="px-6 py-4 text-left">Start Date</th>
                            <th class="px-6 py-4 text-left">Expiry Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($payments as $payment)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4">
                                    <div class="font-semibold text-gray-800">
                                        {{ $payment->agent->name }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $payment->agent->email }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $payment->payment_id }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    ${{ number_format($payment->amount, 2) }}
                                </td>
                                <td class="px-6 py-4 capitalize">
                                    {{ $payment->payment_method }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($payment->status == 'active')
                                        <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full">
                                            Active
                                        </span>
                                    @else
                                        <span class="bg-red-100 text-red-700 text-xs px-3 py-1 rounded-full">
                                            Expired
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($payment->starts_at)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($payment->expires_at)->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-gray-500">
                                    No payment history found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>