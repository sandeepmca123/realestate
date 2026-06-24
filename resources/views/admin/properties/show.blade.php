<x-app-layout>
<div class="min-h-screen bg-gradient-to-br from-sky-50 via-indigo-50 to-purple-100 p-6">

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- HERO --}}
        <div class="rounded-3xl p-6 text-white bg-gradient-to-r from-sky-600 via-blue-600 to-indigo-600 shadow-xl">

            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

                <div>
                    <h1 class="text-3xl md:text-4xl font-bold">
                        {{ $property->title }}
                    </h1>

                    <p class="text-sky-100 mt-2">
                        📍 {{ $property->location }}
                    </p>

                    <div class="flex gap-2 mt-3 flex-wrap">
                        <span class="px-3 py-1 bg-white/20 rounded-full text-sm">
                            {{ ucfirst($property->status) }}
                        </span>

                        <span class="px-3 py-1 bg-white/20 rounded-full text-sm">
                            {{ $property->propertyType->name ?? '-' }}
                        </span>

                        <span class="px-3 py-1 bg-white/20 rounded-full text-sm">
                            {{ $property->city }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- IMAGES + MAP --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="rounded-3xl bg-white/70 backdrop-blur-xl border shadow-xl overflow-hidden">
                @php
                    $images = $property->image ?? [];
                    if (!is_array($images)) $images = [$images];
                @endphp

                <div class="grid grid-cols-2 gap-2 p-4">
                    @forelse($images as $index => $img)

                        @php $path = is_array($img) ? ($img['path'] ?? null) : $img; @endphp
                        @if(!$path) @continue @endif

                        {{-- SHOW ONLY FIRST 4 --}}
                        @if($index < 4)

                            <div class="relative overflow-hidden rounded-2xl group shadow-md cursor-pointer" onclick="openGallery({{ $index }})">
                                <img src="{{ asset($path) }}" class="h-44 w-full object-cover group-hover:scale-110 transition duration-300">

                                {{-- + MORE OVERLAY ON 4TH IMAGE --}}
                                @if($index == 3 && count($images) > 4)
                                    <div class="absolute inset-0 bg-black/60 flex items-center justify-center text-white text-xl font-bold">
                                        +{{ count($images) - 4 }} More
                                    </div>
                                @endif
                            </div>

                        @endif
                    @empty
                        <span>No images are there</span>
                    @endforelse

                </div>
            </div>

            {{-- MAP --}}
            <div class="rounded-3xl bg-white/70 backdrop-blur-xl border shadow-xl overflow-hidden h-max">

                <div class="p-4 border-b flex justify-between">
                    <h3 class="font-bold text-gray-800">📍 Map</h3>
                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Location
                    </span>
                </div>

                <div class="h-[340px]">
                    @if($property->latitude && $property->longitude)
                        <iframe
                            class="w-full h-full"
                            loading="lazy"
                            src="https://www.google.com/maps?q={{ $property->latitude }},{{ $property->longitude }}&z=15&output=embed">
                        </iframe>
                    @else
                        <div class="flex items-center justify-center h-full text-gray-500">
                            No location available
                        </div>
                    @endif
                </div>

            </div>

        </div>

        {{-- QUICK STATS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">

            @foreach([
                ['label'=>'Rent','value'=>$property->monthly_rent,'color'=>'green'],
                ['label'=>'Sale Price','value'=>$property->sale_price,'color'=>'blue'],
                ['label'=>'Expenses','value'=>$property->annual_expenses,'color'=>'red'],
                ['label'=>'Cap Rate','value'=>$property->cap_rate.'%','color'=>'purple'],
            ] as $stat)

                <div class="rounded-2xl bg-white/70 backdrop-blur-xl border p-5 shadow-lg hover:scale-[1.02] transition">

                    <p class="text-gray-500 text-sm">{{ $stat['label'] }}</p>

                    <p class="text-2xl font-bold text-{{ $stat['color'] }}-600 mt-2">
                        ₹{{ is_numeric($stat['value']) ? number_format($stat['value']) : $stat['value'] }}
                    </p>

                </div>

            @endforeach

        </div>

        {{-- DESCRIPTION --}}
        <div class="bg-white border rounded-2xl shadow-sm p-6">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Description</h3>

            <div class="prose max-w-none text-gray-700">
                {!! $property->description !!}
            </div>

            @if($property->property_overview)
                <div class="mt-4 bg-sky-50 border border-sky-100 p-4 rounded-xl text-gray-700 text-sm">
                    {!! $property->property_overview !!}
                </div>
            @endif
        </div>

        {{-- DETAILS GRID --}}
        <div class="rounded-3xl bg-white/70 backdrop-blur-xl border shadow-lg p-6">

            <h3 class="text-xl font-bold mb-5 text-gray-800">📊 Property Details</h3>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">

                @foreach([
                    'City'=>$property->city,
                    'Country'=>$property->country,
                    'Zip'=>$property->zip_code,
                    'Year'=>$property->year_built,
                    'Parking'=>$property->parking_available ? 'Yes' : 'No',
                    'Size'=>$property->building_size.' '.$property->building_size_unit,
                    'Land'=>$property->land_size.' '.$property->land_size_unit,
                    'Status'=>ucfirst($property->status),
                ] as $k=>$v)

                    <div class="p-4 rounded-xl bg-gradient-to-br from-white to-gray-50 border shadow-sm">
                        <p class="text-xs text-gray-500">{{ $k }}</p>
                        <p class="font-semibold text-gray-800">{{ $v }}</p>
                    </div>

                @endforeach

            </div>

        </div>

        {{-- FEATURES --}}
        <div class="bg-white border rounded-2xl p-6">
            <h3 class="text-lg font-bold mb-4">Features</h3>
            <p class="mt-4 text-sm text-gray-600">
                {{-- <strong>Building:</strong>  --}}
                {{ $property->building_features }}
            </p>
        </div>

        {{-- FEATURES --}}
        <div class="bg-white border rounded-2xl p-6">
            <h2 class="text-lg font-bold mb-3">Highlights</h2>
            <div class="text-gray-700">{!! $property->highlights !!}</div>
        </div>

        {{-- NEARBY --}}
        <div class="rounded-3xl bg-white/70 backdrop-blur-xl border shadow-lg p-6">

            <h3 class="text-xl font-bold mb-4">📍 Nearby Places</h3>

            <div class="flex flex-wrap gap-3">
                @foreach($property->nearby ?? [] as $near)
                    <div class="px-4 py-2 bg-gradient-to-r from-indigo-100 to-sky-100 rounded-full border">
                        <span class="font-semibold">{{ $near['name'] }}</span>
                        <span class="text-gray-600 text-sm">({{ $near['distance'] }} km)</span>
                    </div>
                @endforeach
            </div>

        </div>

        {{-- OWNER --}}
        <div class="rounded-3xl bg-gradient-to-r from-purple-600 to-indigo-600 text-white p-6 shadow-xl">

            <h3 class="text-xl font-bold mb-3">🏢 About Owner</h3>

            <div class="text-white/90 leading-relaxed">
                {!! $property->about_owner !!}
            </div>

        </div>

    </div>

</div>

<div id="galleryModal"
     class="hidden fixed inset-0 bg-black/90 z-50 flex items-center justify-center">

    <button onclick="closeGallery()"
        class="absolute top-5 right-5 text-white text-3xl">✕</button>

    <button onclick="prevImage()"
        class="absolute left-5 text-white text-4xl">‹</button>

    <img id="galleryImage"
         class="max-h-[90vh] max-w-[90vw] rounded-xl shadow-lg">

    <button onclick="nextImage()"
        class="absolute right-5 text-white text-4xl">›</button>

</div>
</x-app-layout>
<script>
    let images = @json(array_map(function($img){
        return is_array($img) ? ($img['path'] ?? null) : $img;
    }, $images));

    let currentIndex = 0;

    function openGallery(index) {
        currentIndex = index;
        document.getElementById('galleryModal').classList.remove('hidden');
        showImage();
    }

    function closeGallery() {
        document.getElementById('galleryModal').classList.add('hidden');
    }

    function showImage() {
        let img = images[currentIndex];
        if (!img) return;

        document.getElementById('galleryImage').src = "{{ asset('') }}" + img;
    }

    function nextImage() {
        currentIndex = (currentIndex + 1) % images.length;
        showImage();
    }

    function prevImage() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        showImage();
    }
</script>