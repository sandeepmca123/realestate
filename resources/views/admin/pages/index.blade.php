<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Static Pages
                    </h1>
                    <p class="text-gray-500 mt-1">
                        Manage all website static pages from here.
                    </p>
                </div>

                <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center justify-center gap-2 bg-black text-white px-5 py-3 rounded-xl hover:bg-gray-800 transition shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add New Page
                </a>
            </div>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-2xl shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- TABLE CARD -->
            <div class="bg-white rounded-3xl shadow-lg border border-gray-200 overflow-hidden">

                <!-- TABLE HEADER -->
                <div class="px-6 py-5 border-b bg-gradient-to-r from-gray-50 to-white">
                    <h2 class="text-lg font-semibold text-gray-800">
                        All Pages
                    </h2>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Page
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Slug
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Created
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($pages as $page)
                                <tr class="hover:bg-gray-50 transition">

                                    <!-- TITLE -->
                                    <td class="px-6 py-5">
                                        <div>
                                            <h3 class="text-sm font-semibold text-gray-900">
                                                {{ $page->title }}
                                            </h3>

                                            <p class="text-xs text-gray-500 mt-1">
                                                Static Content Page
                                            </p>
                                        </div>
                                    </td>

                                    <!-- SLUG -->
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-medium">
                                            /{{ $page->slug }}
                                        </span>
                                    </td>

                                    <!-- STATUS -->
                                    <td class="px-6 py-5">
                                        @if($page->status == 'active')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <!-- DATE -->
                                    <td class="px-6 py-5 text-sm text-gray-600">
                                        {{ $page->created_at->format('d M Y') }}
                                    </td>

                                    <!-- ACTIONS -->
                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-3">

                                            <!-- EDIT -->
                                            <a href="{{ route('admin.pages.edit', $page->_id) }}"
                                               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition text-sm font-medium">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m7.586 2.586a2 2 0 010 2.828l-8.586 8.586H7v-4.414l8.586-8.586a2 2 0 012.828 0z"/>
                                                </svg>
                                                Edit
                                            </a>

                                            <!-- DELETE -->
                                            <form action="{{ route('admin.pages.destroy', $page->_id) }}" onsubmit="return confirm('Are you sure you want to delete this page?')" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-red-100 text-red-700 hover:bg-red-200 transition text-sm font-medium">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-1-3H10a1 1 0 00-1 1v2h6V5a1 1 0 00-1-1z"/>
                                                    </svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-14 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                                                </svg>
                                            </div>

                                            <h3 class="text-lg font-semibold text-gray-700">
                                                No Pages Found
                                            </h3>
                                            <p class="text-gray-500 mt-1">
                                                Start by creating your first static page.
                                            </p>
                                        </div>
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