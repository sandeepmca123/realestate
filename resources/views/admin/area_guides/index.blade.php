<x-app-layout>
<div class="p-6 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto mt-10">

        <div class="bg-white rounded-2xl shadow border p-6">

            <!-- Header -->
            <div class="flex justify-between items-center mb-6 border-b pb-4">
                <h2 class="text-2xl font-bold text-gray-800">
                    Area Guides
                </h2>

                <a href="{{ route('admin.area-guides.create') }}"
                   class="bg-black text-white px-5 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                    + Add Area Guide
                </a>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full border border-gray-200 rounded-lg text-sm">

                    <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="p-3 text-left">#</th>
                            <th class="p-3 text-left">Title</th>
                            <th class="p-3 text-left">Price Trends</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($guides as $key => $guide)
                        <tr class="hover:bg-gray-50">

                            <td class="p-4 text-gray-600 font-medium">
                                {{ $key + 1 }}
                            </td>

                            <td class="p-4 font-semibold text-gray-800">
                                {{ $guide->title }}
                            </td>

                            <td class="p-4 text-gray-600">
                                {{ Str::limit($guide->price_trends, 50) }}
                            </td>

                            <td class="p-4">
                                @if($guide->status)
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="p-4 text-right space-x-2">

                                <a href="{{ route('admin.area-guides.view', $guide->_id) }}"
                                   class="bg-green-500 text-white px-3 py-1 rounded text-xs hover:bg-green-600">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('admin.area-guides.edit', $guide->_id) }}"
                                   class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.area-guides.destroy', $guide->_id) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600"
                                        onclick="return confirm('Delete this guide?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-gray-400">
                                No Area Guides Found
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