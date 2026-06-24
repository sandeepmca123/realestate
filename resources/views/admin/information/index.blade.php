<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- Header -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Information List
                    </h2>

                    <a href="{{ route('admin.information.create') }}"
                       class="bg-black text-white px-5 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                        + Add Information
                    </a>
                </div>

                <!-- Success -->
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 border border-green-300 px-4 py-3 rounded mb-6 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Table -->
                <div class="overflow-x-auto">

                    <table class="w-full border border-gray-200 rounded-lg overflow-hidden text-sm">

                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="p-3 text-left">Image</th>
                                <th class="p-3 text-left">Title</th>
                                <th class="p-3 text-left">Phone</th>
                                <th class="p-3 text-left">Email</th>
                                <th class="p-3 text-left">Location</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($infos as $info)
                                <tr class="hover:bg-gray-50">

                                    <!-- Image -->
                                    <td class="p-4">
                                        @if(!empty($info->images) && count($info->images) > 0)
                                            <img src="{{ asset($info->images[0]) }}"
                                                 class="w-12 h-12 object-cover rounded-lg border">
                                        @elseif($info->icon)
                                            <img src="{{ asset($info->icon) }}"
                                                 class="w-12 h-12 object-cover rounded-lg border">
                                        @else
                                            <span class="text-gray-400 text-xs">No Image</span>
                                        @endif
                                    </td>

                                    <!-- Title -->
                                    <td class="p-4 font-semibold text-gray-800">
                                        {{ $info->title }}
                                    </td>

                                    <!-- Phone -->
                                    <td class="p-4 text-gray-600">
                                        {{ $info->phone }}
                                    </td>

                                    <!-- Email -->
                                    <td class="p-4 text-gray-600">
                                        {{ $info->email }}
                                    </td>

                                    <!-- Location -->
                                    <td class="p-4 text-gray-600">
                                        {{ $info->location }}
                                    </td>

                                    <!-- Actions -->
                                    <td class="p-4 text-right space-x-2">
                                        <a href="{{ route('admin.information.edit', $info->_id) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.information.destroy', $info->_id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" onclick="return confirm('Delete this information?')" class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-10 text-center text-gray-400">
                                        No information found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
</x-app-layout>