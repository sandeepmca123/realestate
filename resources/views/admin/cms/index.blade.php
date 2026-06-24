<x-app-layout>
<div class="p-6 bg-gray-100 min-h-screen">

    <div class="max-w-7xl mx-auto mt-10">

        <div class="bg-white rounded-2xl shadow-lg border p-6">

            <!-- HEADER -->
            <div class="flex justify-between items-center mb-6 border-b pb-4">

                <h2 class="text-2xl font-bold text-gray-800">
                    {{ ucfirst(str_replace('_', ' ', $type)) }}
                </h2>

                <a href="{{ route('admin.cms.create', $type) }}"
                   class="bg-black text-white px-5 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                    + Add New {{ ucfirst(str_replace('_', ' ', $type)) }}
                </a>

            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto">

                <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">

                    <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="p-3 text-left">#</th>
                            <th class="p-3 text-left">Title</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-left">Created At</th>
                            <th class="p-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($contents as $index => $content)

                            <tr class="hover:bg-gray-50 transition">

                                <!-- INDEX -->
                                <td class="p-4 font-medium text-gray-600">
                                    {{ $index + 1 }}
                                </td>

                                <!-- TITLE -->
                                <td class="p-4 font-semibold text-gray-800">
                                    {{ $content->title }}
                                </td>

                                <!-- STATUS -->
                                <td class="p-4">
                                    @if($content->status)
                                        <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                            Active
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <!-- DATE -->
                                <td class="p-4 text-gray-500 text-sm">
                                    {{ $content->created_at?->format('d M, Y') }}
                                </td>

                                <!-- ACTIONS -->
                                <td class="p-4 text-right space-x-2">
                                    <a href="{{ route('admin.cms.edit', ['type' => $type, 'id' => $content->_id]) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.cms.destroy', ['type' => $type, 'id' => $content->_id]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" onclick="return confirm('Are you sure?')" class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-10 text-center text-gray-400">
                                    No {{ str_replace('_', ' ', $type) }} found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="mt-6">
                {{ $contents->links() }}
            </div>

        </div>

    </div>

</div>
</x-app-layout>