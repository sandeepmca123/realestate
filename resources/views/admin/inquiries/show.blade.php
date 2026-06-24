<x-app-layout>

    <div class="p-6 bg-gray-100 min-h-screen">

        <div class="max-w-5xl mx-auto">

            <!-- HEADER -->
            <div class="flex items-center justify-between mb-6">

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Contact Inquiry Details
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        View complete inquiry information
                    </p>
                </div>

                <a href="{{ url()->previous() }}"
                    class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-black transition">
                    ← Back
                </a>

            </div>

            <!-- CARD -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

                <!-- TOP -->
                <div class="bg-gradient-to-r from-sky-500 to-sky-600 p-6 text-white">

                    <h2 class="text-xl font-semibold">
                        {{ $inquiry->first_name }} {{ $inquiry->last_name }}
                    </h2>

                    <p class="text-sm text-sky-100 mt-1">
                        Inquiry Submitted on
                        {{ $inquiry->created_at?->format('d M Y, h:i A') }}
                    </p>

                </div>

                <!-- BODY -->
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- EMAIL -->
                    <div class="bg-gray-50 rounded-xl p-4 border">

                        <p class="text-xs uppercase text-gray-400 mb-1">
                            Email
                        </p>

                        <p class="text-gray-800 font-medium">
                            {{ $inquiry->email ?? 'N/A' }}
                        </p>

                    </div>

                    <!-- PHONE -->
                    <div class="bg-gray-50 rounded-xl p-4 border">

                        <p class="text-xs uppercase text-gray-400 mb-1">
                            Phone
                        </p>

                        <p class="text-gray-800 font-medium">
                            {{ $inquiry->phone ?? 'N/A' }}
                        </p>

                    </div>

                    @if($inquiry->location)
                        <div class="bg-gray-50 rounded-xl p-4 border">
                            <p class="text-xs uppercase text-gray-400 mb-1">
                                Location
                            </p>

                            <p class="text-gray-800 font-medium">
                                {{ $inquiry->location ?? 'N/A' }}
                            </p>
                        </div>
                    @endif

                    <!-- PROPERTY TYPE -->
                    <div class="bg-gray-50 rounded-xl p-4 border">

                        <p class="text-xs uppercase text-gray-400 mb-1">
                            Property Type
                        </p>

                        <p class="text-gray-800 font-medium">
                            {{ $inquiry->property->name ?? 'N/A' }}
                        </p>

                    </div>

                    <!-- BUDGET -->
                    <div class="bg-gray-50 rounded-xl p-4 border">

                        <p class="text-xs uppercase text-gray-400 mb-1">
                            Budget
                        </p>

                        <p class="text-gray-800 font-medium">
                            {{ $inquiry->budget ?? 'N/A' }}
                        </p>

                    </div>

                    <!-- INQUIRY TYPE -->
                    <div class="bg-gray-50 rounded-xl p-4 border">

                        <p class="text-xs uppercase text-gray-400 mb-1">
                            Inquiry Type
                        </p>

                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-sky-100 text-sky-700">

                            {{ ucfirst($inquiry->inquiry_type) }}

                        </span>

                    </div>

                </div>

                <!-- MESSAGE -->
                <div class="px-6 pb-6">

                    <div class="bg-gray-50 rounded-xl p-5 border">

                        <p class="text-xs uppercase text-gray-400 mb-3">
                            Message
                        </p>

                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                            {{ $inquiry->message ?? 'No message available' }}
                        </p>

                    </div>

                </div>
            </div>

        </div>

    </div>

</x-app-layout>