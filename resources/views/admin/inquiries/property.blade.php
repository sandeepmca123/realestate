<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">
            <div class="bg-white rounded-2xl shadow border p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b pb-4 mb-6">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Property Inquiry Management
                    </h2>

                    <form method="GET" class="flex gap-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search name, email, phone, property, agent..."
                            class="w-full md:w-80 border rounded-lg px-4 py-2 focus:ring focus:ring-sky-200"
                        >

                        <select name="inquiry_type" class="border rounded-lg px-3 py-2 text-sm">
                            <option value="">All Types</option>
                            <option value="financials">Financials</option>
                            <option value="pricing">Pricing</option>
                            <option value="request_tour">Tour Requests</option>
                            <option value="others">Others</option>
                        </select>

                        <button class="bg-black text-white px-4 rounded-lg">
                            Search
                        </button>

                        @if(request('search'))
                            <a href="{{ url()->current() }}"
                            class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                                Reset
                            </a>
                        @endif
                    </form>

                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="p-3 text-left">Name</th>
                                <th class="p-3 text-left">Contact</th>
                                <th class="p-3 text-left">Agent</th>
                                <th class="p-3 text-left">Property Name</th>
                                <th class="p-3 text-left">Date</th>
                                <th class="p-3 text-left">Action</th>
                            </tr>
                        </thead>

                        <!-- BODY -->
                        <tbody class="divide-y divide-gray-100">

                            @forelse($inquiries as $inq)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4">
                                        <div class="font-semibold text-gray-800">{{ $inq->name }}</div>

                                        <span class="text-xs px-2 py-1 rounded-full bg-sky-50 text-sky-600">
                                            {{ ucfirst($inq->inquiry_type ?? 'general') }}
                                        </span>
                                    </td>

                                    <td class="p-4 text-gray-600 text-xs">
                                        <div>{{ $inq->email }}</div>
                                        <div>{{ $inq->phone }}</div>
                                    </td>
                                    
                                    <td class="p-4 text-gray-700">
                                        <strong>{{ $inq->property->agent->name ?? '-' }}</strong>

                                        <div class="text-xs text-gray-500">
                                            {{ $inq->property->agent->email ?? '' }}<br>
                                            {{ $inq->property->agent->phone ?? '' }}
                                        </div>
                                    </td>

                                    <td class="p-4 text-gray-700">
                                        {{ $inq->property->title ?? 'N/A' }}

                                        <div class="text-xs text-gray-400">
                                            {{ $inq->property->propertyType->name ?? '' }}
                                        </div>
                                    </td>

                                    <td class="p-4 text-gray-500 text-xs">
                                        {{ \Carbon\Carbon::parse($inq->created_at)->format('d M Y, h:i A') }}
                                    </td>

                                    <td class="p-4 text-gray-500 text-x5">
                                        <a href="{{ route('admin.property-inquiries.show', $inq->id) }}" class="bg-gray-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-10 text-center text-gray-400">
                                        No inquiries found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
                <div class="mt-6">
                    {{ $inquiries->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>