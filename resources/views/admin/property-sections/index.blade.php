<x-app-layout>
    <div class="p-6 bg-gray-50 min-h-screen">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <h2 class="text-3xl font-extrabold text-gray-900">Property Sections</h2>
            <a href="{{ route('admin.property-sections.create') }}" 
               class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-black text-white text-sm font-medium rounded hover:bg-gray-800 transition">
                <i class="bi bi-plus-lg mr-2"></i> Add Property Section
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Description</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($PropertySections as $type)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $type->name }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $type->description ?? '--' }}</td>
                        <td class="px-4 py-2 text-sm space-x-2">
                            <a href="{{ route('admin.property-sections.edit', $type->_id) }}" 
                               class="inline-flex items-center px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.property-sections.destroy', $type->_id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" 
                                        class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    @if($PropertySections->isEmpty())
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">No Property Sections Found</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>