<x-app-layout>
<div class="p-6 bg-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto mt-10">

        <div class="bg-white rounded-2xl shadow border p-6">

            <!-- Header -->
            <div class="flex justify-between items-center border-b pb-4 mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Area Guide Details
                </h2>

                <a href="{{ route('admin.area-guides.index') }}"
                   class="text-sm bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded">
                    ← Back
                </a>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">

                <div>
                    <p class="text-gray-500">Title</p>
                    <p class="font-semibold text-gray-800">{{ $guide->title }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Slug</p>
                    <p class="font-semibold text-gray-800">{{ $guide->slug }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-gray-500">Description</p>
                    <p class="text-gray-700 leading-relaxed">{{ $guide->description }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-gray-500">Amenities</p>
                    <p class="text-gray-700">{{ $guide->amenities }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-gray-500">Transport</p>
                    <p class="text-gray-700">{{ $guide->transport }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-gray-500">Price Trends</p>
                    <p class="text-gray-700">{{ $guide->price_trends }}</p>
                </div>

                <!-- Status -->
                <div>
                    <p class="text-gray-500">Status</p>

                    @if($guide->status)
                        <span class="inline-block mt-1 px-3 py-1 text-xs rounded bg-green-100 text-green-700">
                            Active
                        </span>
                    @else
                        <span class="inline-block mt-1 px-3 py-1 text-xs rounded bg-red-100 text-red-600">
                            Inactive
                        </span>
                    @endif
                </div>

                <div>
                    <p class="text-gray-500">Created By</p>
                    <p class="font-medium text-gray-800">{{ $guide->created_by ?? 'Admin' }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Created At</p>
                    <p class="text-gray-700">
                        {{ $guide->created_at?->format('d M, Y H:i') }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Updated At</p>
                    <p class="text-gray-700">
                        {{ $guide->updated_at?->format('d M, Y H:i') }}
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>
</x-app-layout>