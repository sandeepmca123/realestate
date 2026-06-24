<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto mt-10">
            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- Header -->
                <div class="border-b pb-4 mb-6 flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            Edit Information
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Update details carefully
                        </p>
                    </div>

                    <a href="{{ route('admin.information.index') }}"
                    class="text-gray-600 hover:text-black text-sm underline">
                        Back
                    </a>
                </div>

                <form action="{{ route('admin.information.update',$info->_id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- GRID TOP -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Title -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                            <input type="text" name="title" value="{{ $info->title }}" placeholder="Enter title"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black">
                        </div>

                        <!-- Location Type -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Location Type</label>
                            <input type="text" name="location_type" value="{{ $info->location_type }}" placeholder="Office / Branch / Store"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black">
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                            <input type="text" name="phone" value="{{ $info->phone }}" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="Enter phone number">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ $info->email }}" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="Enter email">
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="mt-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Address</label>
                        <input type="text" name="address" value="{{ $info->address }}" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="Enter address">

                    </div>

                    <!-- Description -->
                    <div class="mt-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Short Description
                        </label>
                        <textarea name="short_description" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="Write short description">
                            {{ $info->short_description }}
                        </textarea>
                    </div>

                    <hr class="my-6">

                    <!-- SOCIAL LINKS -->
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Social Links</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <!-- Instagram -->
                        <div>
                            <label class="text-sm font-medium text-gray-700">Instagram</label>
                            <input type="text" name="social_links[instagram]" value="{{ $info->social_links['instagram'] ?? '' }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1" placeholder="Instagram URL">
                        </div>

                        <!-- LinkedIn -->
                        <div>
                            <label class="text-sm font-medium text-gray-700">LinkedIn</label>
                            <input type="text" name="social_links[linkedin]" value="{{ $info->social_links['linkedin'] ?? '' }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1" placeholder="LinkedIn URL">
                        </div>

                        <!-- Facebook -->
                        <div>
                            <label class="text-sm font-medium text-gray-700">Facebook</label>
                            <input type="text" name="social_links[facebook]" value="{{ $info->social_links['facebook'] ?? '' }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1" placeholder="Facebook URL">
                        </div>

                    </div>

                    <hr class="my-6">

                    <!-- GALLERY -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Gallery Images
                            </label>

                            @if($info->images)
                                <div class="flex gap-2 flex-wrap mb-2">
                                    @foreach($info->images as $img)
                                        <img src="{{ asset($img) }}"
                                            class="w-20 h-20 rounded-lg object-cover">
                                    @endforeach
                                </div>
                            @endif

                            <input type="file" name="images[]" multiple class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50">
                        </div>

                        <!-- Location -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Location
                            </label>
                            <input type="text" name="location" value="{{ $info->location }}" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-between items-center mt-8 pt-4 border-t">
                        <a href="{{ route('admin.information.index') }}" class="text-gray-600 hover:text-black text-sm underline">
                            Cancel
                        </a>

                        <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                            Update Information
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>