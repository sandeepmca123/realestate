<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">
            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- Header -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Additional Services
                    </h2>
                    <a href="{{ route('admin.services.create') }}" class="bg-black text-white px-5 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                        + Add Service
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
                                <th class="p-3 text-left">#</th>
                                <th class="p-3 text-left">Section</th>
                                <th class="p-3 text-left">Title</th>
                                <th class="p-3 text-left">Description</th>
                                <th class="p-3 text-left">Icon</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($services as $key => $service)
                                <tr class="hover:bg-gray-50">

                                    <!-- S.NO -->
                                    <td class="p-4 text-gray-600 font-medium">
                                        {{ $key + 1 }}
                                    </td>

                                    <!-- Section -->
                                    <td class="p-4 text-gray-700">
                                        {{ $service->section }}
                                    </td>

                                    <!-- Title -->
                                    <td class="p-4 font-semibold text-gray-800">
                                        {{ $service->title }}
                                    </td>

                                    <!-- Description -->
                                    <td class="p-4 text-gray-600 text-sm">
                                        {{ Str::limit($service->description, 60) }}
                                    </td>

                                    <!-- Icon -->
                                    <td class="p-4">
                                        @if($service->icon)
                                            <img src="{{ asset($service->icon) }}" class="w-10 h-10 object-cover rounded">
                                        @else
                                            <span class="text-gray-400 text-xs">No Icon</span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="p-4 text-right space-x-2">
                                        <a href="{{ route('admin.services.edit', $service->_id) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.services.destroy', $service->_id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this service?')" class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-10 text-center text-gray-400">
                                        No services found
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