<x-app-layout>

<div class="p-6 bg-gray-100 min-h-screen">
    <div class="max-w-5xl mx-auto">

        <!-- HEADER -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Agent Profile</h1>
            <p class="text-gray-500 mt-1">Update your public profile information</p>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-100 px-4 py-3 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-100 px-4 py-3 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-100 px-4 py-3">
                <ul class="list-disc pl-5 text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('agent.profile.update') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            @php
                $detailData = $detail->agentDetail ?? null;
            @endphp

            <div class="bg-white rounded-3xl shadow-sm border overflow-hidden">

                <!-- HEADER -->
                <div class="bg-gradient-to-r from-sky-500 to-blue-600 p-8 text-white">
                    <h2 class="text-2xl font-bold">Public Agent Information</h2>
                    <p class="text-sm text-sky-100 mt-2">
                        These details will appear on frontend property pages
                    </p>
                </div>

                <div class="p-8">

                    <!-- IMAGES -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                        <!-- PROFILE -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Profile Image
                            </label>

                            <input type="file" name="profile_image" accept="image/*"
                                   class="w-full border border-gray-300 rounded-xl p-3">

                            @if(!empty($detail->img))
                                <img src="{{ asset($detail->img) }}"
                                     class="w-24 h-24 rounded-full object-cover mt-4 border">
                            @endif
                        </div>

                        <!-- COVER -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Cover Image
                            </label>

                            <input type="file" name="cover_image" accept="image/*"
                                   class="w-full border border-gray-300 rounded-xl p-3">

                            @if(!empty($detailData?->cover_image))
                                <img src="{{ asset($detailData->cover_image) }}"
                                     class="w-full h-28 rounded-xl object-cover mt-4 border">
                            @endif
                        </div>

                    </div>

                    <!-- BASIC INFO -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Full Name</label>
                            <input type="text" name="full_name"
                                   value="{{ old('full_name', $detail->name) }}"
                                   class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email', $detail->email) }}"
                                   class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Phone</label>
                            <input type="text" name="phone"
                                   value="{{ old('phone', $detail->phone) }}"
                                   class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">WhatsApp</label>
                            <input type="text" name="whatsapp"
                                   value="{{ old('whatsapp', $detailData?->whatsapp) }}"
                                   class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                        </div>

                    </div>

                    <!-- MORE DETAILS -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Designation</label>
                            <input type="text" name="designation"
                                   value="{{ old('designation', $detailData?->designation) }}"
                                   class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Experience</label>
                            <input type="text" name="experience"
                                   value="{{ old('experience', $detailData?->experience) }}"
                                   class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Specialization</label>
                            <input type="text" name="specialization"
                                   value="{{ old('specialization', $detailData?->specialization) }}"
                                   class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                        </div>

                    </div>

                    <div class="grid grid-cols-3 md:grid-cols-3 gap-6 mt-6">

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Agency</label>
                            <input type="text" name="agency"
                                   value="{{ old('agency', $detailData?->agency) }}"
                                   class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Agent License</label>
                            <input type="text" name="license"
                                   value="{{ old('license', $detailData?->license) }}"
                                   class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Tax Number</label>
                            <input type="text" name="tax_number"
                                   value="{{ old('tax_number', $detailData?->tax_number) }}"
                                   class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                        </div>

                    </div>

                    <div class="mt-6">
                        <label class="text-sm font-semibold text-gray-700">
                            Service Area
                        </label>

                        <textarea name="service_area" rows="3" class="w-full mt-2 border border-gray-300 rounded-xl p-3">
                            {{ old('service_area', $detailData?->service_area) }}
                        </textarea>
                    </div>

                    <!-- ADDRESS -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">

                        <input type="text" name="city"
                               placeholder="City"
                               value="{{ old('city', $detailData?->city) }}"
                               class="border rounded-xl p-3">

                        <input type="text" name="state"
                               placeholder="State"
                               value="{{ old('state', $detailData?->state) }}"
                               class="border rounded-xl p-3">

                        <input type="text" name="country"
                               placeholder="Country"
                               value="{{ old('country', $detailData?->country) }}"
                               class="border rounded-xl p-3">

                    </div>

                    <!-- ADDRESS -->
                    <div class="mt-6">
                        <label class="text-sm font-semibold text-gray-700">
                            Address
                        </label>

                        <textarea name="address" rows="3"
                            class="w-full mt-2 border border-gray-300 rounded-xl p-3">{{ old('address', $detailData?->address) }}</textarea>
                    </div>

                    <!-- BIO -->
                    <div class="mt-6">
                        <label class="text-sm font-semibold text-gray-700">About Agent</label>
                        <textarea name="bio" rows="5"
                            class="w-full mt-2 border border-gray-300 rounded-xl p-3">{{ old('bio', $detailData?->bio) }}</textarea>
                    </div>

                    <!-- SOCIAL -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

                        <input type="url" name="facebook" placeholder="Facebook" value="{{ old('facebook', $detailData?->facebook) }}"
                            class="border rounded-xl p-3">

                        <input type="url" name="instagram" placeholder="Instagram" value="{{ old('instagram', $detailData?->instagram) }}"
                            class="border rounded-xl p-3">

                        <input type="url" name="linkedin" placeholder="LinkedIn" value="{{ old('linkedin', $detailData?->linkedin) }}"
                            class="border rounded-xl p-3">

                        <input type="url" name="youtube" placeholder="YouTube" value="{{ old('youtube', $detailData?->youtube) }}"
                            class="border rounded-xl p-3">

                    </div>

                    <!-- SUBMIT -->
                    <div class="mt-8 flex justify-end">
                        <button class="bg-sky-600 hover:bg-sky-700 text-white px-8 py-3 rounded-xl">
                            Update Profile
                        </button>
                    </div>

                </div>
            </div>

        </form>

    </div>
</div>

</x-app-layout>