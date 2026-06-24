<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- Header -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Property Categories
                    </h2>

                    <a href="{{ route('admin.property_category.create') }}"
                       class="bg-black text-white px-5 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                        + Add Category
                    </a>
                </div>

                <!-- Success Message -->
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
                                <th class="p-3 text-left">Category Name</th>
                                <th class="p-3 text-left">Sections</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($categories as $key => $category)

                                <!-- Parent Row -->
                                <tr class="hover:bg-gray-50">
                                    
                                    <!-- S.No -->
                                    <td class="p-4 font-medium text-gray-600">
                                        {{ $key + 1 }}
                                    </td>

                                    <!-- Category -->
                                    <td class="p-4 font-semibold text-gray-800">
                                        {{ $category->name }}
                                    </td>

                                    <!-- Sections (MULTIPLE) -->
                                    <td class="p-4">
                                        @forelse($category->sections as $section)
                                            <span class="bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs mr-1 mb-1 inline-block">
                                                {{ $section->name }}
                                            </span>
                                        @empty
                                            <span class="text-gray-400 text-xs">No Section</span>
                                        @endforelse
                                    </td>

                                    <!-- Actions -->
                                    <td class="p-4 text-right space-x-2">

                                        <a href="{{ route('admin.property_category.edit', $category->_id) }}"
                                           class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.property_category.destroy', $category->_id) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600"
                                                onclick="return confirm('Delete this category?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </td>
                                </tr>

                                <!-- CHILD ROWS (Optional better UI) -->
                                @foreach($category->children as $k => $sub)
                                    <tr class="bg-gray-50">

                                        <td></td>

                                        <!-- Subcategory Name -->
                                        <td class="p-3 pl-10 text-gray-600">
                                            ↳ {{ $sub->name }}
                                        </td>

                                        <!-- Sections -->
                                        <td class="p-3">
                                            @forelse($sub->sections as $section)
                                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs mr-1">
                                                    {{ $section->name }}
                                                </span>
                                            @empty
                                                -
                                            @endforelse
                                        </td>

                                        <!-- Actions -->
                                        <td class="p-3 text-right space-x-2">

                                            <a href="{{ route('admin.property_category.edit', $sub->_id) }}"
                                               class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="{{ route('admin.property_category.destroy', $sub->_id) }}"
                                                  method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')

                                                <button class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600"
                                                    onclick="return confirm('Delete this sub category?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @endforeach

                            @empty
                                <tr>
                                    <td colspan="5" class="p-10 text-center text-gray-400">
                                        No categories found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
                <div class="p-4 border-t">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>