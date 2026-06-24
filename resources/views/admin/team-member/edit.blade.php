<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Edit Team Member
                    </h2>

                    <a href="{{ route('admin.team-members.index') }}"
                       class="text-sm text-gray-600 hover:text-black underline">
                        Back
                    </a>
                </div>

                <!-- ERRORS -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg text-sm">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.team-members.update', $member->_id) }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <!-- GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Agents</label>
                            <select name="agent_id" id="agent_select"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                                <option value="">Select Agent</option>
                                @foreach($agents as $agent)
                                    <option value="{{ $agent->id }}" {{$member->agent_id == $agent->id ? "selected" : ""}}>{{ $agent->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Teams</label>
                            <select name="team_id" id="team_select"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                                <option value="">Select Team</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}" {{$member->team_id == $team->id ? "selected" : ""}}>{{ $team->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- NAME -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Full Name
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $member->name) }}"
                                   class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black"
                                   required>
                        </div>

                        <!-- PROFESSION -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Profession
                            </label>

                            <input type="text"
                                   name="profession"
                                   value="{{ old('profession', $member->profession) }}"
                                   class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                        </div>

                        <!-- PHOTO -->
                        <div class="md:col-span-2">
                            <label class="text-sm font-semibold text-gray-700">
                                Profile Photo
                            </label>

                            <div class="flex items-center gap-4 mt-2">

                                <!-- CURRENT IMAGE -->
                                @if($member->photo)
                                    <img src="{{ asset($member->photo) }}"
                                         class="w-16 h-16 rounded-full object-cover border">
                                @endif

                                <!-- UPLOAD -->
                                <input type="file"
                                       name="photo"
                                       class="w-full border border-gray-300 p-3 rounded-lg bg-gray-50">
                            </div>

                        </div>

                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-end gap-3 mt-8">

                        <a href="{{ route('admin.team-members.index') }}"
                           class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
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
</x-app-layout>