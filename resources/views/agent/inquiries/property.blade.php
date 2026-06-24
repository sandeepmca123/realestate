<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-6">
        <div class="max-w-7xl mx-auto">

            {{-- HEADER --}}
            <div class="mb-6 bg-gradient-to-r from-sky-500 to-blue-600 rounded-3xl p-6 shadow-lg text-white">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h2 class="text-3xl font-bold">
                            Property Inquiries
                        </h2>

                        <p class="text-white/80 mt-2 text-sm">
                            Manage and track all customer property inquiries
                        </p>
                    </div>

                    <div
                        class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-3xl">
                        📩
                    </div>
                </div>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="mb-5 bg-green-100 border border-green-200 text-green-700 px-5 py-4 rounded-2xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- TABLE CARD --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            Inquiry List
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Total Inquiries: {{ $inquiries->count() }}
                        </p>
                    </div>
                    <form method="GET" class="mt-4 flex flex-col md:flex-row gap-3 md:items-center">

                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, phone, property..."
                            class="w-full md:w-96 px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">

                        <button class="bg-black text-white px-5 py-2 rounded-xl hover:bg-gray-800 transition">
                            Search
                        </button>

                        @if(request('search'))
                            <a href="{{ url()->current() }}"
                            class="px-5 py-2 rounded-xl bg-gray-200 hover:bg-gray-300 transition">
                                Reset
                            </a>
                        @endif

                    </form>
                </div>

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr class="text-left text-xs uppercase tracking-wider text-gray-500">

                                <th class="px-6 py-4 font-semibold">
                                    Customer
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Property
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Inquiry Date
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Assigned To
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Status
                                </th>

                                <th class="px-6 py-4 font-semibold text-center">
                                    Action
                                </th>

                            </tr>
                        </thead>

                        {{-- BODY --}}
                        <tbody class="divide-y divide-gray-100">

                            @forelse($inquiries as $inq)
                                <tr class="hover:bg-sky-50/40 transition duration-200">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center font-bold text-lg">
                                                {{ strtoupper(substr($inq->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <h4 class="font-semibold text-gray-800">
                                                    {{ $inq->name }}
                                                </h4>

                                                <p class="text-sm text-gray-500">
                                                    {{ $inq->email }}
                                                </p>

                                                <p class="text-sm text-gray-500">
                                                    {{ $inq->phone }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- PROPERTY --}}
                                    <td class="px-6 py-5">
                                        <div class="max-w-[250px]">
                                            <p class="font-semibold text-gray-800 line-clamp-1">
                                                {{ $inq->property->title }}
                                            </p>

                                            <p class="text-xs text-gray-500 mt-1">
                                                Property Inquiry
                                            </p>
                                        </div>
                                    </td>

                                    {{-- DATE --}}
                                    <td class="px-6 py-5">
                                        <div>
                                            <p class="font-medium text-gray-700">
                                                {{ $inq->created_at?->format('d M Y') }}
                                            </p>

                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $inq->created_at?->format('h:i A') }}
                                            </p>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        <form method="POST" action="{{ route('agent.property-inquiries.assign', $inq->id) }}">
                                            @csrf
                                            @method('PATCH')

                                            <select name="assigned_to" onchange="this.form.submit()" class="w-full rounded-xl border border-gray-200 
                                                bg-gray-50 px-3 py-2 text-sm focus:border-sky-500 focus:ring focus:ring-sky-200">

                                                <option value="">Unassigned</option>

                                                @foreach($teamMembers as $member)
                                                    <option value="{{ $member->id }}" {{ $inq->assigned_to == $member->id ? 'selected' : '' }}>
                                                        {{ $member->name }}
                                                    </option>
                                                @endforeach

                                            </select>

                                            @if($inq->assigned_to)
                                                <p class="text-xs text-gray-500 mt-1">
                                                    Assigned
                                                </p>
                                            @endif
                                        </form>
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-6 py-5">
                                        <form action="{{ route('agent.property-inquiries.updateStatus', $inq->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <select name="status" onchange="this.form.submit()"
                                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-sky-500 focus:ring focus:ring-sky-200">

                                                <option value="pending"
                                                    {{ $inq->status == 'pending' ? 'selected' : '' }}>
                                                    Pending
                                                </option>

                                                <option value="contacted"
                                                    {{ $inq->status == 'contacted' ? 'selected' : '' }}>
                                                    Contacted
                                                </option>

                                                <option value="purchased"
                                                    {{ $inq->status == 'purchased' ? 'selected' : '' }}>
                                                    Purchased
                                                </option>

                                                <option value="cancelled"
                                                    {{ $inq->status == 'cancelled' ? 'selected' : '' }}>
                                                    Cancelled
                                                </option>

                                            </select>
                                        </form>
                                    </td>

                                    {{-- ACTION --}}
                                    <td class="px-6 py-5">
                                        <div class="flex justify-center">
                                            <a href="{{ route('agent.property-inquiries.show', $inq->id) }}"
                                                class="w-10 h-10 rounded-xl bg-sky-500 hover:bg-sky-600 text-white flex items-center justify-center transition shadow-sm">

                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div
                                                class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center text-4xl mb-4">
                                                📭
                                            </div>

                                            <h3
                                                class="text-lg font-semibold text-gray-700">
                                                No inquiries found
                                            </h3>

                                            <p class="text-sm text-gray-500 mt-1">
                                                Customer inquiries will appear here
                                            </p>
                                        </div>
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