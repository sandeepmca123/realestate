<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Edit Team Member
                    </h2>

                    <a href="{{ route('agent.team-members.index') }}"
                       class="text-sm text-gray-600 hover:text-black underline">
                        Back
                    </a>
                </div>

                <form id="teamMemberForm" action="{{ route('agent.team-members.update', $member->_id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Team</label>
                            <select name="team_id" id="team_select" class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                                <option value="">Select Team</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}" {{ $member->team_id == $team->id?'selected':'' }}>{{ $team->name }}</option>
                                @endforeach
                            </select>
                            <p id="teamError" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <!-- NAME -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Full Name
                            </label>

                            <input type="text" id="name" name="name" value="{{ old('name', $member->name) }}" class="w-full border border-gray-300 p-3 
                                rounded-lg mt-1 focus:ring-2 focus:ring-black">
                            <p id="nameError" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <!-- PROFESSION -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Profession
                            </label>

                            <input type="text" id="profession" name="profession" value="{{ old('profession', $member->profession) }}" class="w-full border border-gray-300 
                                p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                            <p id="professionError" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <!-- PHOTO -->
                        <div class="md:col-span-2">
                            <label class="text-sm font-semibold text-gray-700">
                                Profile Photo
                            </label>

                            <div class="flex items-center gap-4 mt-2">
                                @if($member->photo)
                                    <img src="{{ asset($member->photo) }}" class="w-16 h-16 rounded-full object-cover border">
                                @endif
                                <input type="file" id="photo" name="photo" class="w-full border border-gray-300 p-3 rounded-lg bg-gray-50">
                                <p id="photoError" class="text-red-500 text-sm mt-1 hidden"></p>
                            </div>
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-end gap-3 mt-8">
                        <a href="{{ route('agent.team-members.index') }}" class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                            Cancel
                        </a>

                        <button class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 transition">
                            Update Member
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script>

        document.getElementById('teamMemberForm').addEventListener('submit', function(e) {

            let isValid = true;

            // INPUTS
            let team = document.getElementById('team_select');
            let name = document.getElementById('name');
            let profession = document.getElementById('profession');
            let photo = document.getElementById('photo');

            // ERRORS (make sure you add these in HTML if not present)
            let teamError = document.getElementById('teamError');
            let nameError = document.getElementById('nameError');
            let professionError = document.getElementById('professionError');
            let photoError = document.getElementById('photoError');

            // RESET ERRORS
            [teamError, nameError, professionError, photoError].forEach(el => {
                if(el) el.classList.add('hidden');
            });

            [team, name, profession, photo].forEach(el => {
                if(el) el.classList.remove('border-red-500');
            });

            // TEAM VALIDATION
            if(team.value.trim() === '') {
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

            // PHOTO VALIDATION (OPTIONAL IN EDIT)
            if(photo.files.length > 0) {

                let file = photo.files[0];

                let allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/jpg',
                    'image/gif',
                    'image/avif'
                ];

                // TYPE CHECK
                if(!allowedTypes.includes(file.type)) {
                    isValid = false;
                    photoError.innerText = 'Only JPG, JPEG, PNG, GIF, AVIF allowed';
                    photoError.classList.remove('hidden');
                    photo.classList.add('border-red-500');
                }

                // SIZE CHECK (5MB)
                if(file.size > 5 * 1024 * 1024) {
                    isValid = false;
                    photoError.innerText = 'Image must be less than 5MB';
                    photoError.classList.remove('hidden');
                    photo.classList.add('border-red-500');
                }
            }

            if(!isValid) {
                e.preventDefault();
            }

        });

        </script>
</x-app-layout>