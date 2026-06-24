<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto mt-10">
            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- Header -->
                <div class="border-b pb-4 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Add Information
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Fill all required details carefully
                    </p>
                </div>

                <!-- Form -->
                <form action="{{ route('admin.information.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Grid Top -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Title -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Title
                            </label>
                            <input type="text" name="title" placeholder="Enter title" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                        </div>

                        <!-- Location Type -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Location Type
                            </label>
                            <input type="text" name="location_type" placeholder="Office / Branch / Store"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Phone Number
                            </label>
                            <input type="text" name="phone" placeholder="Enter phone number"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Email
                            </label>
                            <input type="email" name="email" placeholder="Enter email"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="mt-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Address
                        </label>
                        <input type="text" name="address" placeholder="Enter address"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                    </div>

                    <!-- Description -->
                    <div class="mt-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Short Description
                        </label>
                        <textarea name="short_description" rows="3" placeholder="Write short description"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                        </textarea>
                    </div>

                    <hr class="my-6">

                    <!-- Social Links -->
                    <h3 class="text-lg font-bold text-gray-800 mb-4">
                        Social Links
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <!-- Instagram -->
                        <div>
                            <label class="text-sm font-medium text-gray-700">Instagram</label>
                            <input type="text" name="social_links[instagram]" class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1"
                                placeholder="Instagram URL">
                        </div>

                        <!-- LinkedIn -->
                        <div>
                            <label class="text-sm font-medium text-gray-700">LinkedIn</label>
                            <input type="text" name="social_links[linkedin]" class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1"
                                placeholder="LinkedIn URL">
                        </div>

                        <!-- Facebook -->
                        <div>
                            <label class="text-sm font-medium text-gray-700">Facebook</label>
                            <input type="text" name="social_links[facebook]" class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1"
                                placeholder="Facebook URL">
                        </div>

                    </div>

                    <hr class="my-6">

                    <!-- Bottom Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Gallery Images
                            </label>
                            <input type="file" name="images[]" multiple class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50">
                        </div>

                        <!-- Location -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Location
                            </label>
                            <input type="text" name="location" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center mt-8 pt-4 border-t">
                        <a href="{{ route('admin.information.index') }}" class="text-gray-600 hover:text-black text-sm underline">
                            Cancel
                        </a>

                        <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                            Save Information
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>