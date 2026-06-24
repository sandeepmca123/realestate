<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">

        <div class="max-w-6xl mx-auto">

            <!-- HEADER -->
            <div class="bg-white rounded-2xl shadow-lg border p-6 mb-6">

                <div class="flex justify-between items-start">

                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">
                            {{ $property->title }}
                        </h1>

                        <p class="text-gray-500 mt-2">
                            📍 {{ $property->location ?? 'No location' }}
                        </p>
                    </div>

                    <a href="{{ route('admin.properties.index') }}"
                    class="text-sm underline text-gray-600 hover:text-black">
                        Back
                    </a>

                </div>

            </div>

            <!-- CONTENT GRID -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- LEFT SIDE -->
                <div class="md:col-span-2 space-y-6">

                    <!-- DESCRIPTION -->
                    <div class="bg-white p-6 rounded-2xl shadow border">
                        <h3 class="text-lg font-semibold mb-3">Description</h3>
                        <div class="text-gray-700 text-sm leading-relaxed">
                            {!! $property->description !!}
                        </div>
                    </div>

                    <!-- OVERVIEW -->
                    @if(!empty($property->property_overview))
                    <div class="bg-white p-6 rounded-2xl shadow border">
                        <h3 class="text-lg font-semibold mb-3">Property Overview</h3>
                        <div class="text-gray-700 text-sm leading-relaxed">
                            {!! $property->property_overview !!}
                        </div>
                    </div>
                    @endif

                    <!-- IMAGES -->
                    @if(!empty($property->image))
                    <div class="bg-white p-6 rounded-2xl shadow border">
                        <h3 class="text-lg font-semibold mb-4">Images</h3>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($property->image as $img)
                                <img src="{{ asset($img['path']) }}"
                                    class="w-full h-32 object-cover rounded-lg border">
                            @endforeach
                        </div>

                    </div>
                    @endif

                </div>

                <!-- RIGHT SIDE -->
                <div class="space-y-6">

                    <!-- QUICK INFO -->
                    <div class="bg-white p-5 rounded-2xl shadow border">
                        <h3 class="text-lg font-semibold mb-3">Quick Details</h3>

                        <div class="space-y-2 text-sm">

                            <p><span class="font-semibold">Agent:</span>
                                {{ $property->agent->name ?? '-' }}
                            </p>

                            <p><span class="font-semibold">Type:</span>
                                {{ $property->propertyType->name ?? '-' }}
                            </p>

                            <p><span class="font-semibold">Status:</span>
                                {{ $property->status->name ?? '-' }}
                            </p>

                            <p><span class="font-semibold">Price:</span>
                                ${{ $property->price ?? 'N/A' }}
                            </p>

                            <p><span class="font-semibold">Cap Rate:</span>
                                {{ $property->cap_rate_min ?? '-' }}%
                            </p>

                            <p><span class="font-semibold">Rent:</span>
                                ${{ $property->monthly_rent ?? '-' }}
                            </p>

                        </div>
                    </div>

                    <!-- MAP -->
                    <div class="bg-white p-5 rounded-2xl shadow border">
                        <h3 class="text-lg font-semibold mb-3">Location Map</h3>

                        <div id="map" class="h-64 rounded-lg border"></div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>