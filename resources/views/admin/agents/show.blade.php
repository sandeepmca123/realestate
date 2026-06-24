<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Agent Details
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Complete agent profile and listed properties
                    </p>
                </div>

                <a href="{{ url()->previous() }}" class="px-5 py-2.5 rounded-xl bg-gray-900 text-white hover:bg-black transition">
                    ← Back
                </a>
            </div>

            <!-- PROFILE CARD -->
            <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-sky-500 to-sky-700 p-8 md:p-10">
                    <div class="flex flex-col lg:flex-row lg:items-center gap-8">

                        <!-- PROFILE IMAGE -->
                        <div class="flex justify-center lg:justify-start">
                            <img src="{{ $agent->img ? asset($agent->img) : 'https://img.magnific.com/free-psd/contact-icon-illustration-isolated_23-2151903337.jpg' }}"
                                class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-xl object-cover">
                        </div>

                        <!-- MAIN INFO -->
                        <div class="flex-1 text-white space-y-5">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                <div>
                                    <h2 class="text-3xl md:text-4xl font-bold">
                                        {{ $agent->name }}
                                    </h2>

                                    <p class="text-sky-100 mt-1 text-base md:text-lg">
                                        {{ $agent->agentDetail->designation ?? 'Real Estate Agent' }}
                                    </p>
                                </div>

                                <!-- BADGE BOX -->
                                <div class="bg-white/10 backdrop-blur-md rounded-xl px-4 py-3 text-sm space-y-1 border border-white/20">
                                    <p>
                                        <span class="text-sky-100">Registered:</span>
                                        {{ \Carbon\Carbon::parse($agent->created_at)->format('d M Y') }}
                                    </p>

                                    <p>
                                        <span class="text-sky-100">Agent ID:</span>
                                        {{ $agent->id }}
                                    </p>
                                </div>
                            </div>

                            <!-- STATS GRID -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-2">
                                <div class="bg-white/10 border border-white/20 rounded-xl p-3">
                                    <p class="text-xs text-sky-100">Email</p>
                                    <p class="font-semibold truncate">{{ $agent->email }}</p>
                                </div>

                                <div class="bg-white/10 border border-white/20 rounded-xl p-3">
                                    <p class="text-xs text-sky-100">Phone</p>
                                    <p class="font-semibold">{{ $agent->phone }}</p>
                                </div>

                                <div class="bg-white/10 border border-white/20 rounded-xl p-3">
                                    <p class="text-xs text-sky-100">Experience</p>
                                    <p class="font-semibold">{{ $agent->agentDetail->experience ?? '-' }}</p>
                                </div>

                                <div class="bg-white/10 border border-white/20 rounded-xl p-3">
                                    <p class="text-xs text-sky-100">Properties</p>
                                    <p class="font-semibold">{{ $agent->properties->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BODY -->
                <div class="p-8 space-y-10">

                    <!-- BIO SECTION -->
                    <div class="bg-white border rounded-3xl shadow-sm p-6 hover:shadow-md transition">

                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 flex items-center justify-center">
                                <span class="text-sky-600 text-lg">🧑‍💼</span>
                            </div>

                            <h3 class="text-xl font-bold text-gray-800">
                                Biography
                            </h3>
                        </div>

                        <div class="text-gray-600 leading-relaxed bg-gray-50 border rounded-2xl p-5">
                            {{ $agent->agentDetail->bio ?? 'No biography available.' }}
                        </div>
                    </div>

                    <!-- PROFESSIONAL INFORMATION -->
                    <div class="bg-white border rounded-3xl shadow-sm p-8">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-12 h-12 rounded-2xl bg-sky-100 flex items-center justify-center">
                                <span class="text-sky-600 text-xl">📊</span>
                            </div>

                            <div>
                                <h3 class="text-2xl font-bold text-gray-800">
                                    Professional Information
                                </h3>

                                <p class="text-sm text-gray-500">
                                    Agent profile, office details and social presence
                                </p>
                            </div>
                        </div>

                        <div class="grid lg:grid-cols-2 gap-6">
                            <div class="bg-gradient-to-br from-sky-50 to-white border rounded-3xl p-6">

                                <h4 class="text-lg font-bold text-gray-800 mb-5">
                                    🏢 Office Information
                                </h4>

                                <div class="space-y-4">
                                    <div class="flex justify-between border-b pb-3">
                                        <span class="text-gray-500">Agency</span>
                                        <span class="font-semibold text-gray-800">
                                            {{ $agent->agentDetail->agency ?? '-' }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between border-b pb-3">
                                        <span class="text-gray-500">License</span>
                                        <span class="font-semibold text-gray-800">
                                            {{ $agent->agentDetail->license ?? '-' }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between border-b pb-3">
                                        <span class="text-gray-500">Tax Number</span>
                                        <span class="font-semibold text-gray-800">
                                            {{ $agent->agentDetail->tax_number ?? '-' }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Service Area</span>
                                        <span class="font-semibold text-gray-800">
                                            {{ $agent->agentDetail->service_area ?? '-' }}
                                        </span>
                                    </div>
                                </div>

                            </div>

                            <div class="bg-gradient-to-br from-indigo-50 to-white border rounded-3xl p-6">
                                <h4 class="text-lg font-bold text-gray-800 mb-5">
                                    👤 Personal Information
                                </h4>

                                <div class="space-y-4">
                                    <div class="flex justify-between border-b pb-3">
                                        <span class="text-gray-500">Designation</span>
                                        <span class="font-semibold text-gray-800">
                                            {{ $agent->agentDetail->designation ?? '-' }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between border-b pb-3">
                                        <span class="text-gray-500">Experience</span>
                                        <span class="font-semibold text-gray-800">
                                            {{ $agent->agentDetail->experience ?? '-' }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between border-b pb-3">
                                        <span class="text-gray-500">Specialization</span>
                                        <span class="font-semibold text-gray-800">
                                            {{ $agent->agentDetail->specialization ?? '-' }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Location</span>
                                        <span class="font-semibold text-gray-800">
                                            {{ $agent->agentDetail->city ?? '-' }},
                                            {{ $agent->agentDetail->state ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 bg-gray-50 border rounded-3xl p-6">
                            <h4 class="font-bold text-gray-800 mb-3">
                                📍 Address
                            </h4>

                            <p class="text-gray-600">
                                {{ $agent->agentDetail->address ?? 'No address available' }}
                            </p>
                        </div>

                        <div class="mt-8">
                            <h4 class="font-bold text-gray-800 mb-5">
                                🌐 Social Presence
                            </h4>

                            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                                <a href="{{ $agent->agentDetail->facebook ?? '#' }}" class="bg-blue-50 hover:bg-blue-100 border rounded-2xl p-5 text-center transition"
                                    target="_blank">

                                    <div class="text-2xl mb-2">📘</div>
                                    <div class="font-semibold text-gray-700">Facebook</div>

                                </a>

                                <a href="{{ $agent->agentDetail->instagram ?? '#' }}" class="bg-pink-50 hover:bg-pink-100 border rounded-2xl p-5 text-center transition"
                                    target="_blank">

                                    <div class="text-2xl mb-2">📷</div>
                                    <div class="font-semibold text-gray-700">Instagram</div>

                                </a>

                                <a href="{{ $agent->agentDetail->linkedin ?? '#' }}" class="bg-sky-50 hover:bg-sky-100 border rounded-2xl p-5 text-center transition"
                                    target="_blank">

                                    <div class="text-2xl mb-2">💼</div>
                                    <div class="font-semibold text-gray-700">LinkedIn</div>

                                </a>

                                <a href="{{ $agent->agentDetail->youtube ?? '#' }}" class="bg-red-50 hover:bg-red-100 border rounded-2xl p-5 text-center transition"
                                    target="_blank">

                                    <div class="text-2xl mb-2">▶️</div>
                                    <div class="font-semibold text-gray-700">YouTube</div>

                                </a>

                                <a href="https://wa.me/{{ $agent->agentDetail->whatsapp ?? '' }}" class="bg-green-50 hover:bg-green-100 border rounded-2xl p-5 text-center transition"
                                    target="_blank">

                                    <div class="text-2xl mb-2">💬</div>
                                    <div class="font-semibold text-gray-700">WhatsApp</div>

                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                @if(!empty($agent['teams']))
                    <div class="p-8 space-y-10">
                        <h3 class="text-2xl font-bold text-gray-800">
                            👥 Teams
                        </h3>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">

                            @foreach($agent['teams'] as $team)
                                <div class="bg-white border rounded-3xl shadow-sm overflow-hidden flex flex-col">

                                    <!-- TEAM HEADER -->
                                    <div class="flex items-center gap-4 p-5 border-b bg-gray-50">
                                        <img src="{{ asset('public/'.$team['photo']) }}" class="w-12 h-12 rounded-xl object-cover border">
                                        <div>
                                            <h4 class="font-bold text-lg text-gray-800">
                                                {{ $team['name'] }}
                                            </h4>

                                            <p class="text-xs text-gray-500">
                                                {{ count($team['teamMembers'] ?? []) }} Members
                                            </p>
                                        </div>
                                    </div>

                                    <!-- MEMBERS LIST (SCROLLABLE) -->
                                    <div class="p-4 max-h-72 overflow-y-auto space-y-3">
                                        @foreach($team['teamMembers'] ?? [] as $member)
                                            <div class="flex items-center gap-3 bg-gray-50 hover:bg-gray-100 transition p-3 rounded-xl">
                                                <img src="{{ asset('public/'.$member['photo']) }}" class="w-10 h-10 rounded-full object-cover border">
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-gray-800 truncate">
                                                        {{ $member['name'] }}
                                                    </p>

                                                    <p class="text-xs text-gray-500 truncate">
                                                        {{ $member['profession'] }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                    <!-- LISTED PROPERTIES -->
                <div class="p-8 space-y-10">

                    <!-- HEADER -->
                    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">

                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                                🏠 Listed Properties
                            </h3>
                            <p class="text-gray-500 text-sm mt-1">
                                Overview of all properties listed by this agent
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="px-4 py-2 rounded-full bg-sky-100 text-sky-700 font-semibold text-sm shadow-sm">
                                {{ $agent->properties->count() }} Total Listings
                            </span>
                        </div>

                    </div>

                    @if($agent->properties->count() > 0)

                    <!-- STATS CARDS -->
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">

                        @php
                            $total = $agent->properties->count();
                            $active = $agent->properties->where('status','available')->count();
                            $sold = $agent->properties->where('status','sold')->count();
                            $rented = $agent->properties->where('status','rented')->count();
                            $inactive = $agent->properties->where('status','inactive')->count();
                        @endphp

                        <div class="bg-white border rounded-2xl p-5 text-center shadow-sm hover:shadow-md transition">
                            <p class="text-gray-500 text-sm">Total</p>
                            <p class="text-2xl font-bold text-sky-600">{{ $total }}</p>
                        </div>

                        <div class="bg-white border rounded-2xl p-5 text-center shadow-sm hover:shadow-md transition">
                            <p class="text-gray-500 text-sm">Active</p>
                            <p class="text-2xl font-bold text-green-600">{{ $active }}</p>
                        </div>

                        <div class="bg-white border rounded-2xl p-5 text-center shadow-sm hover:shadow-md transition">
                            <p class="text-gray-500 text-sm">Sold</p>
                            <p class="text-2xl font-bold text-gray-700">{{ $sold }}</p>
                        </div>

                        <div class="bg-white border rounded-2xl p-5 text-center shadow-sm hover:shadow-md transition">
                            <p class="text-gray-500 text-sm">Rented</p>
                            <p class="text-2xl font-bold text-sky-700">{{ $rented }}</p>
                        </div>

                        <div class="bg-white border rounded-2xl p-5 text-center shadow-sm hover:shadow-md transition">
                            <p class="text-gray-500 text-sm">Inactive</p>
                            <p class="text-2xl font-bold text-red-500">{{ $inactive }}</p>
                        </div>

                    </div>

                    <!-- PROPERTY GRID -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">

                        @foreach($agent->properties as $property)

                            @php
                                $images = $property->image ?? [];

                                if (!is_array($images)) {
                                    $images = [$images];
                                }

                                $firstImage = null;

                                foreach ($images as $img) {
                                    if (is_string($img)) {
                                        $firstImage = $img;
                                        break;
                                    } elseif (is_array($img) && isset($img['path'])) {
                                        $firstImage = $img['path'];
                                        break;
                                    }
                                }

                                $imageUrl = $firstImage
                                    ? asset('public/'.$firstImage)
                                    : "https://thumbs.dreamstime.com/b/dummy-neighbor-chat-23372551.jpg";
                            @endphp

                            <!-- PROPERTY CARD -->
                            <div class="group bg-white border rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300">

                                <!-- IMAGE -->
                                <div class="relative h-56 overflow-hidden">

                                    <img src="{{ $imageUrl }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition duration-500">

                                    <!-- PRICE BADGE -->
                                    <div class="absolute top-3 left-3 bg-black/70 text-white px-3 py-1 rounded-full text-sm">
                                        ₹{{ number_format($property->sale_price ?? $property->monthly_rent ?? 0) }}
                                    </div>

                                    <!-- STATUS -->
                                    <div class="absolute top-3 right-3 px-3 py-1 text-xs rounded-full font-semibold
                                        {{ $property->status == 'available' ? 'bg-green-500 text-white' : 'bg-gray-800 text-white' }}">
                                        {{ ucfirst($property->status ?? 'Active') }}
                                    </div>

                                </div>

                                <!-- CONTENT -->
                                <div class="p-5 space-y-3">

                                    <h4 class="font-bold text-lg text-gray-800 truncate group-hover:text-sky-600 transition">
                                        {{ $property['title'] ?? 'Untitled Property' }}
                                    </h4>

                                    <p class="text-xs text-gray-400">
                                        📅 Listed: {{ \Carbon\Carbon::parse($property['created_at'] ?? now())->format('d M Y') }}
                                    </p>

                                    <p class="text-sm text-gray-500 truncate">
                                        📍 {{ $property->location ?? '-' }}
                                    </p>

                                    <!-- INFO GRID -->
                                    <div class="grid grid-cols-3 gap-2 text-xs text-gray-600">

                                        <div class="bg-gray-50 rounded-xl p-2 text-center">
                                            <p class="font-semibold">{{ $property->building_size ?? '-' }}</p>
                                            <p class="text-gray-400">Size</p>
                                        </div>

                                        <div class="bg-gray-50 rounded-xl p-2 text-center">
                                            <p class="font-semibold">{{ $property->year_built ?? '-' }}</p>
                                            <p class="text-gray-400">Year</p>
                                        </div>

                                        <div class="bg-gray-50 rounded-xl p-2 text-center">
                                            <p class="font-semibold">
                                                {{ $property->parking_available ? 'Yes' : 'No' }}
                                            </p>
                                            <p class="text-gray-400">Parking</p>
                                        </div>

                                    </div>

                                    <!-- FOOTER -->
                                    <div class="flex items-center justify-between pt-2">

                                        <p class="font-bold text-green-600 text-lg">
                                            ₹{{ number_format($property->sale_price ?? $property->monthly_rent ?? 0) }}
                                        </p>

                                        <span class="text-xs px-3 py-1 rounded-full bg-sky-100 text-sky-700 font-semibold">
                                            {{ ucfirst($property->propertyType->name ?? 'Sale') }}
                                        </span>

                                    </div>

                                    <a href="{{ route('admin.properties.show', $property->_id ?? $property->id) }}"
                                        class="block text-center mt-3 bg-sky-500 hover:bg-sky-600 text-white py-2.5 rounded-xl transition font-semibold">

                                        View Details →
                                    </a>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    @else

                    <!-- EMPTY STATE -->
                    <div class="text-center py-16 bg-white border rounded-3xl shadow-sm">
                        <div class="text-5xl mb-3">🏠</div>
                        <h4 class="text-lg font-semibold text-gray-700">No Properties Found</h4>
                        <p class="text-gray-500 mt-2">This agent has not listed any properties yet.</p>
                    </div>

                    @endif

                </div>

                <!-- BACK BUTTON -->
                <div class="flex justify-end mb-4 p-5">
                    <a href="{{ url()->previous() }}"
                        class="px-10 py-3 bg-gray-900 text-white rounded-2xl hover:bg-black transition shadow-md">
                        ← Back to Agents
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>