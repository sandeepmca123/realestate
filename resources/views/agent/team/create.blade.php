<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Add New Team
                    </h2>

                    <a href="{{ route('agent.team.index') }}"
                       class="text-sm text-gray-600 hover:text-black underline">
                        Back
                    </a>
                </div>

                <form id="teamForm"
                      action="{{ route('agent.team.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <!-- GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- NAME -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Team Name
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black"
                                   placeholder="Enter full name">

                            <p id="nameError" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <!-- PHOTO -->
                        <div class="md:col-span-2">
                            <label class="text-sm font-semibold text-gray-700">
                                Profile Photo
                            </label>

                            <input type="file"
                                   name="photo"
                                   id="photo"
                                   accept=".jpg,.jpeg,.png,.gif,.avif"
                                   class="w-full border border-gray-300 p-3 rounded-lg mt-1 bg-gray-50">

                            <p id="photoError" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-end gap-3 mt-8">

                        <a href="{{ route('agent.team.index') }}"
                           class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                            Cancel
                        </a>

                        <button type="submit"
                                class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 transition">
                            Save Member
                        </button>

                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- JAVASCRIPT VALIDATION -->
    <script>

        document.getElementById('teamForm').addEventListener('submit', function(e) {

            let isValid = true;

            // INPUTS
            let name = document.getElementById('name');
            let photo = document.getElementById('photo');

            // ERRORS
            let nameError = document.getElementById('nameError');
            let photoError = document.getElementById('photoError');

            // RESET
            nameError.classList.add('hidden');
            photoError.classList.add('hidden');

            name.classList.remove('border-red-500');
            photo.classList.remove('border-red-500');

            // NAME VALIDATION
            if(name.value.trim() === '') {

                isValid = false;

                nameError.innerText = 'Team name is required';
                nameError.classList.remove('hidden');

                name.classList.add('border-red-500');
            }

            // PHOTO VALIDATION
            if(photo.files.length === 0) {

                isValid = false;

                photoError.innerText = 'Profile photo is required';
                photoError.classList.remove('hidden');

                photo.classList.add('border-red-500');

            } else if(photo.files.length > 0) {

                let file = photo.files[0];

                let allowedTypes = [
                    'jpeg',
                    'png',
                    'jpg'
                ];

                // TYPE CHECK
                if(!allowedTypes.includes(file.type)) {

                    isValid = false;

                    photoError.innerText = 'Only JPG, PNG, JPEG files are allowed';
                    photoError.classList.remove('hidden');

                    photo.classList.add('border-red-500');
                }

                // SIZE CHECK (5MB)
                if(file.size > 5 * 1024 * 1024) {

                    isValid = false;

                    photoError.innerText = 'Image size must be less than 5MB';
                    photoError.classList.remove('hidden');

                    photo.classList.add('border-red-500');
                }
            }

            // STOP SUBMIT
            if(!isValid) {
                e.preventDefault();
            }

        });

    </script>

</x-app-layout>