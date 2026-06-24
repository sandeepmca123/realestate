<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- Header -->
                <div class="border-b pb-4 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Edit Service
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Update service details
                    </p>
                </div>

                <!-- Errors -->
                @if($errors->any())
                    <div class="mb-6 bg-red-50 text-red-600 border border-red-200 px-4 py-3 rounded-lg text-sm">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    $features = is_array($service->features)
                        ? $service->features
                        : json_decode($service->features, true) ?? [];
                @endphp

                <!-- Form -->
                <form action="{{ route('admin.other-services.update', $service->_id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                        <input type="text"
                               name="title"
                               value="{{ old('title', $service->title) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 outline-none">
                    </div>

                    <!-- Description -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                        <textarea name="description"
                                  rows="4"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 outline-none">{{ old('description', $service->description) }}</textarea>
                    </div>

                    <!-- Current Icon -->
                    @if($service->icon)
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Current Icon
                            </label>
                            <img src="{{ asset($service->icon) }}"
                                 class="w-14 h-14 object-contain border rounded-lg bg-gray-50 p-1">
                        </div>
                    @endif

                    <!-- Change Icon -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Change Icon
                        </label>
                        <input type="file"
                               name="img"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50">
                        <p class="text-xs text-gray-400 mt-1">
                            Leave empty if you don't want to change icon
                        </p>
                    </div>

                    <!-- FEATURES -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Features
                        </label>

                        <div id="features-wrapper" class="space-y-2">

                            @forelse($features as $feature)
                                <div class="flex gap-2 feature-item">
                                    <input type="text"
                                           name="features[]"
                                           value="{{ $feature }}"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 outline-none">

                                    <button type="button"
                                            onclick="removeFeature(this)"
                                            class="px-3 py-2 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600">
                                        ✕
                                    </button>
                                </div>
                            @empty
                                <div class="flex gap-2 feature-item">
                                    <input type="text"
                                           name="features[]"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 outline-none"
                                           placeholder="Enter feature">

                                    <button type="button"
                                            onclick="removeFeature(this)"
                                            class="px-3 py-2 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600">
                                        ✕
                                    </button>
                                </div>
                            @endforelse

                        </div>

                        <button type="button"
                                onclick="addFeature()"
                                class="mt-3 text-sm text-sky-600 hover:underline">
                            + Add More Feature
                        </button>
                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-between items-center pt-4 border-t">

                        <a href="{{ route('admin.other-services.index') }}"
                           class="text-gray-600 hover:text-black text-sm underline">
                            Cancel
                        </a>

                        <button type="submit"
                                class="bg-sky-500 text-white px-6 py-2 rounded-lg text-sm hover:bg-sky-600 transition">
                            Update Service
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- JS -->
    <script>
        function addFeature() {
            const wrapper = document.getElementById('features-wrapper');

            const div = document.createElement('div');
            div.className = "flex gap-2 feature-item";

            div.innerHTML = `
                <input type="text"
                    name="features[]"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 outline-none"
                    placeholder="Enter feature">

                <button type="button"
                    onclick="removeFeature(this)"
                    class="px-3 py-2 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600">
                    ✕
                </button>
            `;

            wrapper.appendChild(div);
        }

        function removeFeature(btn) {
            const wrapper = document.getElementById('features-wrapper');
            const items = wrapper.querySelectorAll('.feature-item');

            // prevent removing last one
            if (items.length <= 1) return;

            btn.parentElement.remove();
        }
    </script>

</x-app-layout>