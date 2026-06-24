<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">
            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Add Team Member
                    </h2>

                    <a href="{{ route('agent.team-members.index') }}"
                       class="text-sm text-gray-600 hover:text-black underline">
                        Back
                    </a>
                </div>

                <form id="teamMemberForm"
                      action="{{ route('agent.team-members.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- TEAM -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Team
                            </label>

                            <select name="team_id"
                                    id="team_id"
                                    class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">

                                <option value="">Select Team</option>

                                @foreach($teams as $team)
                                    <option value="{{ $team->_id }}">
                                        {{ $team->name }}
                                    </option>
                                @endforeach

                            </select>

                            <p id="teamError" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <!-- NAME -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Full Name
                            </label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black"
                                   placeholder="Enter full name">

                            <p id="nameError" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <!-- PROFESSION -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Profession
                            </label>

                            <input type="text"
                                   id="profession"
                                   name="profession"
                                   class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black"
                                   placeholder="e.g. Real Estate Agent">

                            <p id="professionError" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <!-- PHOTO -->
                        <div class="md:col-span-2">

                            <label class="text-sm font-semibold text-gray-700">
                                Profile Photo
                            </label>

                            <input type="file"
                                   id="photo"
                                   name="photo"
                                   accept=".jpg,.jpeg,.png,.gif,.avif"
                                   class="w-full border border-gray-300 p-3 rounded-lg mt-1 bg-gray-50">

                            <p id="photoError" class="text-red-500 text-sm mt-1 hidden"></p>

                        </div>

                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-end gap-3 mt-8">

                        <a href="{{ route('agent.team-members.index') }}"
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

    <!-- VALIDATION -->
    <script>

        document.getElementById('teamMemberForm').addEventListener('submit', function(e) {

            let isValid = true;

            // INPUTS
            let team = document.getElementById('team_id');
            let name = document.getElementById('name');
            let profession = document.getElementById('profession');
            let photo = document.getElementById('photo');

            // ERRORS
            let teamError = document.getElementById('teamError');
            let nameError = document.getElementById('nameError');
            let professionError = document.getElementById('professionError');
            let photoError = document.getElementById('photoError');

            // RESET
            [teamError, nameError, professionError, photoError].forEach(el => {
                el.classList.add('hidden');
            });

            [team, name, profession, photo].forEach(el => {
                el.classList.remove('border-red-500');
            });

            // TEAM VALIDATION
            if(team.value === '') {

                isValid = false;

                teamError.innerText = 'Please select a team';
                teamError.classList.remove('hidden');

                team.classList.add('border-red-500');
            }

            // NAME VALIDATION
            if(name.value.trim() === '') {

                isValid = false;

                nameError.innerText = 'Full name is required';
                nameError.classList.remove('hidden');

                name.classList.add('border-red-500');
            }

            // PROFESSION VALIDATION
            if(profession.value.trim() === '') {

                isValid = false;

                professionError.innerText = 'Profession is required';
                professionError.classList.remove('hidden');

                profession.classList.add('border-red-500');
            }

            // PHOTO REQUIRED
            if(photo.files.length === 0) {

                isValid = false;

                photoError.innerText = 'Profile photo is required';
                photoError.classList.remove('hidden');

                photo.classList.add('border-red-500');

            } else {

                let file = photo.files[0];

                let allowedTypes = [
                    'jpeg',
                    'png',
                    'jpg',
                ];

                // TYPE VALIDATION
                if(!allowedTypes.includes(file.type)) {

                    isValid = false;

                    photoError.innerText = 'Only JPG, JPEG and PNG files are allowed';
                    photoError.classList.remove('hidden');

                    photo.classList.add('border-red-500');
                }

                // SIZE VALIDATION (5MB)
                if(file.size > 5 * 1024 * 1024) {

                    isValid = false;

                    photoError.innerText = 'Image size must be less than 5MB';
                    photoError.classList.remove('hidden');

                    photo.classList.add('border-red-500');
                }
            }

            // STOP FORM
            if(!isValid) {
                e.preventDefault();
            }

        });

    </script>

</x-app-layout>