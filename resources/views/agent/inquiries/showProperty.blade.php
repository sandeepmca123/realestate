<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-6xl mx-auto">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Property Inquiry Details
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Complete inquiry and property information
                    </p>
                </div>

                <a href="{{ url()->previous() }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-900 text-white rounded-xl hover:bg-black transition shadow-sm">
                    ← Back
                </a>
            </div>

            <!-- MAIN CARD -->
            <div class="bg-white rounded-3xl shadow-lg border border-gray-200 overflow-hidden">

                <!-- TOP -->
                <div class="bg-gradient-to-r from-sky-500 to-sky-700 p-8 text-white">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                        <div>
                            <h2 class="text-3xl font-bold">
                                {{ $inquiry->property->title ?? 'N/A' }}
                            </h2>

                            <p class="mt-2 text-sky-100">
                                {{ $inquiry->property->location ?? 'N/A' }}
                            </p>
                        </div>

                        <div class="bg-white/10 backdrop-blur-md rounded-2xl px-6 py-4 border border-white/20">
                            <p class="text-sm text-sky-100 mb-1">
                                Inquiry Submitted
                            </p>

                            <p class="font-semibold">
                                {{ optional($inquiry)->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </p>
                        </div>

                    </div>
                </div>

                <!-- BODY -->
                <div class="p-6 space-y-8">

                    <!-- INQUIRY INFO -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">
                            Inquiry Information
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                            <div class="bg-gray-50 border rounded-2xl p-5">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Customer Name
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->name ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="bg-gray-50 border rounded-2xl p-5">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Email
                                </p>

                                <p class="font-semibold text-gray-800 break-all">
                                    {{ $inquiry->email ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="bg-gray-50 border rounded-2xl p-5">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Phone
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->phone ?? 'N/A' }}
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- MESSAGE -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">
                            Inquiry Message
                        </h3>

                        <div class="bg-sky-50 border border-sky-100 rounded-2xl p-6">
                            <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                                {{ $inquiry->message ?? 'No message available' }}
                            </p>
                        </div>
                    </div>

                    <!-- STATUS UPDATE CARD (MODERN UI) -->
                    <div class="bg-gradient-to-br from-white to-sky-50 border border-sky-100 rounded-2xl shadow-sm p-6 space-y-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">
                                    Inquiry Management
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    Update status & assign team member
                                </p>
                            </div>

                            <!-- STATUS BADGE -->
                            <span class="px-3 py-1 rounded-full text-xs font-semibold shadow-sm
                                @if($inquiry->status == 'pending') bg-yellow-100 text-yellow-700
                                @elseif($inquiry->status == 'contacted') bg-blue-100 text-blue-700
                                @elseif($inquiry->status == 'purchased') bg-green-100 text-green-700
                                @elseif($inquiry->status == 'cancelled') bg-red-100 text-red-700
                                @endif
                            ">
                                {{ ucfirst($inquiry->status ?? 'pending') }}
                            </span>
                        </div>

                        <!-- GRID -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                                <label class="text-xs text-gray-500 mb-2 block">
                                    Change Status
                                </label>

                                <form action="{{ route('agent.property-inquiries.updateStatus', $inquiry->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status"
                                            onchange="this.form.submit()"
                                            class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">

                                        <option value="pending" {{ $inquiry->status == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="contacted" {{ $inquiry->status == 'contacted' ? 'selected' : '' }}>
                                            Contacted
                                        </option>

                                        <option value="purchased" {{ $inquiry->status == 'purchased' ? 'selected' : '' }}>
                                            Purchased
                                        </option>

                                        <option value="cancelled" {{ $inquiry->status == 'cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>

                                    </select>
                                </form>
                            </div>

                            <!-- ASSIGN -->
                            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                                <label class="text-xs text-gray-500 mb-2 block">
                                    Assign Team Member
                                </label>

                                <form action="{{ route('agent.property-inquiries.assign', $inquiry->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <select name="assigned_to" onchange="this.form.submit()"
                                        class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">

                                        <option value="">Unassigned</option>

                                        @foreach($teamMembers as $member)
                                            <option value="{{ $member->id }}"
                                                {{ $inquiry->assigned_to == $member->id ? 'selected' : '' }}>
                                                {{ $member->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- PROPERTY DETAILS -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">
                            Property Details
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Sale Price
                                </p>

                                <p class="text-lg font-bold text-sky-600">
                                    ₹{{ number_format($inquiry->property->sale_price ?? 0) }}
                                </p>
                            </div>

                            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Monthly Rent
                                </p>

                                <p class="text-lg font-bold text-green-600">
                                    ₹{{ number_format($inquiry->property->monthly_rent ?? 0) }}
                                </p>
                            </div>

                            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Year Built
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->property->year_built ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Building Size
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->property->building_size ?? 'N/A' }}
                                    {{ $inquiry->property->building_size_unit ?? '' }}
                                </p>
                            </div>

                            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Land Size
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->property->land_size ?? 'N/A' }}
                                    {{ $inquiry->property->land_size_unit ?? '' }}
                                </p>
                            </div>

                            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Total Space Available
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->property->total_space_available ?? 'N/A' }}
                                    {{ $inquiry->property->total_size_unit ?? '' }}
                                </p>
                            </div>

                            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Cap Rate
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->property->cap_rate ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Annual Expenses
                                </p>

                                <p class="font-semibold text-gray-800">
                                    ₹{{ number_format($inquiry->property->annual_expenses ?? 0) }}
                                </p>
                            </div>

                            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Parking Available
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->property->parking_available ? 'Yes' : 'No' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- PROPERTY DESCRIPTION -->
                    @if($inquiry->property->description)
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">
                            Property Description
                        </h3>

                        <div class="bg-gray-50 border rounded-2xl p-6 prose max-w-none">
                            {!! $inquiry->property->description !!}
                        </div>
                    </div>
                    @endif

                    <!-- PROPERTY OVERVIEW -->
                    @if($inquiry->property->property_overview)
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">
                            Property Overview
                        </h3>

                        <div class="bg-gray-50 border rounded-2xl p-6 prose max-w-none">
                            {!! $inquiry->property->property_overview !!}
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>