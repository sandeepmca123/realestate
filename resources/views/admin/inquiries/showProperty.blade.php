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

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Inquiry Info</h3>

                        <div class="grid md:grid-cols-4 gap-5">

                            {{-- TYPE --}}
                            <div class="bg-gray-50 border rounded-2xl p-5">
                                <p class="text-xs text-gray-400">Inquiry Type</p>
                                <p class="font-semibold text-gray-800 capitalize">
                                    {{ $inquiry->inquiry_type ?? '-' }}
                                </p>
                            </div>

                            {{-- DATE --}}
                            <div class="bg-gray-50 border rounded-2xl p-5">
                                <p class="text-xs text-gray-400">Preferred Date</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->date ? \Carbon\Carbon::parse($inquiry->date)->format('d M Y') : '-' }}
                                </p>
                            </div>

                            {{-- MILITARY --}}
                            <div class="bg-gray-50 border rounded-2xl p-5">
                                <p class="text-xs text-gray-400">Military Service</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->is_military ? 'Yes' : 'No' }}
                                </p>
                            </div>

                            {{-- STATUS --}}
                            <div class="bg-gray-50 border rounded-2xl p-5">
                                <p class="text-xs text-gray-400">Status</p>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $inquiry->status === 'pending'
                                        ? 'bg-yellow-100 text-yellow-700'
                                        : ($inquiry->status === 'completed'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-gray-100 text-gray-700') }}">
                                    {{ ucfirst($inquiry->status ?? 'pending') }}
                                </span>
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

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">
                            Agent Information
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                            <div class="bg-gray-50 border rounded-2xl p-5">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Agent Name
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->property->agent->name ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="bg-gray-50 border rounded-2xl p-5">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Email
                                </p>

                                <p class="font-semibold text-gray-800 break-all">
                                    {{ $inquiry->property->agent->email ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="bg-gray-50 border rounded-2xl p-5">
                                <p class="text-xs uppercase text-gray-400 mb-2">
                                    Phone
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $inquiry->property->agent->phone ?? 'N/A' }}
                                </p>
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