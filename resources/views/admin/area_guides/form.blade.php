<x-app-layout>
<div class="p-6 bg-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto mt-10">

        <div class="bg-white rounded-2xl shadow border p-6">

            <!-- Header -->
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                {{ isset($guide) ? 'Edit Area Guide' : 'Add Area Guide' }}
            </h2>

            <form action="{{ isset($guide)
                ? route('admin.area-guides.update', $guide->_id)
                : route('admin.area-guides.store') }}"
                method="POST">

                @csrf
                @if(isset($guide))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Title -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Title</label>
                        <input type="text" name="title"
                               value="{{ $guide->title ?? old('title') }}"
                               class="w-full border p-2 rounded mt-1">
                    </div>

                    <!-- Slug -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Slug</label>
                        <input type="text" name="slug"
                               value="{{ $guide->slug ?? old('slug') }}"
                               class="w-full border p-2 rounded mt-1">
                    </div>

                    <!-- Price Trends -->
                    <div class="md:col-span-2">
                        <label class="text-sm font-semibold text-gray-700">Price Trends</label>
                        <textarea name="price_trends" rows="3"
                                  class="w-full border p-2 rounded mt-1">{{ $guide->price_trends ?? old('price_trends') }}</textarea>
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="text-sm font-semibold text-gray-700">Description</label>
                        <textarea name="description" rows="5"
                                  class="w-full border p-2 rounded mt-1">{{ $guide->description ?? old('description') }}</textarea>
                    </div>

                    <!-- Amenities -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Amenities</label>
                        <textarea name="amenities" rows="3"
                                  class="w-full border p-2 rounded mt-1">{{ $guide->amenities ?? old('amenities') }}</textarea>
                    </div>

                    <!-- Transport -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Transport</label>
                        <textarea name="transport" rows="3"
                                  class="w-full border p-2 rounded mt-1">{{ $guide->transport ?? old('transport') }}</textarea>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Status</label>
                        <select name="status" class="w-full border p-2 rounded mt-1">
                            <option value="1" {{ (isset($guide) && $guide->status) ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ (isset($guide) && !$guide->status) ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex justify-between mt-8">

                    <a href="{{ route('admin.area-guides.index') }}"
                       class="text-gray-600 underline">
                        Cancel
                    </a>

                    <button type="submit"
                            class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                        {{ isset($guide) ? 'Update' : 'Create' }}
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
</x-app-layout>