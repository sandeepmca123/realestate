<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- Header -->
                <div class="border-b pb-4 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Add New Additional Service
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Create a new Additional service for your platform
                    </p>
                </div>

                <!-- Errors -->
                @if($errors->any())
                    <div class="mb-6 bg-red-100 text-red-700 border border-red-300 px-4 py-3 rounded text-sm">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Section -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Section
                        </label>
                        <input type="text"
                               name="section"
                               value="{{ old('section') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none"
                               placeholder="e.g. Residential, Commercial">
                    </div>

                    <!-- Title -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Title
                        </label>
                        <input type="text"
                               name="title"
                               value="{{ old('title') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none"
                               placeholder="Service title">
                    </div>

                    <!-- Description -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea name="description"
                                  rows="4"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none"
                                  placeholder="Write service description...">{{ old('description') }}</textarea>
                    </div>

                    <!-- Icon -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Service Icon
                        </label>
                        <input type="file"
                               name="img"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50">
                        <p class="text-xs text-gray-400 mt-1">
                            PNG, JPG, SVG recommended
                        </p>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center pt-4 border-t">

                        <a href="{{ route('admin.services.index') }}"
                           class="text-gray-600 hover:text-black text-sm underline">
                            Cancel
                        </a>

                        <button type="submit"
                                class="bg-black text-white px-6 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                            Save Service
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</x-app-layout>