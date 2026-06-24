<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- Header -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Filters
                    </h2>

                    <a href="{{ route('admin.filters.create') }}"
                       class="bg-black text-white px-5 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                        + Add Filter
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
                                <th class="p-3 text-left">Filter Name</th>
                                <th class="p-3 text-left">Section</th>
                                <th class="p-3 text-left">Category / Sub</th>
                                <th class="p-3 text-left">Field Type</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($filters as $key => $filter)

                                <tr class="hover:bg-gray-50">

                                    <!-- S.NO -->
                                    <td class="p-4 text-gray-600 font-medium">
                                        {{ $key + 1 }}
                                    </td>

                                    <!-- NAME -->
                                    <td class="p-4 font-semibold text-gray-800">
                                        {{ $filter->name }}
                                    </td>

                                    <!-- SECTION -->
                                    <td class="p-4">
                                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">
                                            {{ $filter->section()?->name ?? 'N/A' }}
                                        </span>
                                    </td>

                                    <!-- CATEGORY / SUB -->
                                    <td class="p-4 text-sm text-gray-600">

                                        <div class="font-medium text-gray-800">
                                            {{ $filter->category()?->name ?? 'N/A' }}
                                        </div>

                                        <div class="text-xs text-gray-500">
                                            ↳ {{ $filter->subCategory()?->name ?? 'No Sub Category' }}
                                        </div>

                                    </td>

                                    <!-- FIELD TYPE -->
                                    <td class="p-4">

                                        @php
                                            $type = $filter->field_type;
                                        @endphp

                                        <span class="px-2 py-1 rounded text-xs
                                            {{ $type == 'text' ? 'bg-gray-100 text-gray-700' : '' }}
                                            {{ $type == 'editor' ? 'bg-purple-100 text-purple-700' : '' }}
                                            {{ $type == 'single_select' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $type == 'multi_select' ? 'bg-orange-100 text-orange-700' : '' }}
                                        ">
                                            {{ ucfirst(str_replace('_',' ', $type)) }}
                                        </span>

                                    </td>

                                    <!-- ACTIONS -->
                                    <td class="p-4 text-right space-x-2">

                                        <a href="{{ route('admin.filters.edit', $filter->_id) }}"
                                           class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.filters.destroy', $filter->_id) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600"
                                                onclick="return confirm('Are you sure?')">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="p-10 text-center text-gray-400">
                                        No filters found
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