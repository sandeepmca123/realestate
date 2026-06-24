<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow border p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center border-b pb-4 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Property Views Analytics
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">

                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="p-3 text-left">Customer</th>
                                <th class="p-3 text-left">Email</th>
                                <th class="p-3 text-left">Phone</th>
                                <th class="p-3 text-left">Property</th>
                                <th class="p-3 text-left w-[30%]">Property Location</th>
                                <th class="p-3 text-left">Views</th>
                                <th class="p-3 text-left">Last Viewed</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($views as $view)
                                <tr class="hover:bg-gray-50">

                                    <!-- CUSTOMER -->
                                    <td class="p-4 font-semibold text-gray-800">
                                        {{ $view->customer->name ?? $view->name ?? 'Guest' }}
                                    </td>

                                    <!-- EMAIL -->
                                    <td class="p-4 text-gray-600">
                                        {{ $view->customer->email ?? $view->email ?? '-' }}
                                    </td>

                                    <!-- PHONE -->
                                    <td class="p-4 text-gray-600">
                                        {{ $view->customer->phone ?? $view->phone ?? '-' }}
                                    </td>

                                    <!-- PROPERTY -->
                                    <td class="p-4 text-gray-700">
                                        {{ $view->property->title ?? 'Deleted Property' }}
                                    </td>

                                    <!-- PROPERTY -->
                                    <td class="p-4 text-gray-700">
                                        {{ $view->property->location ?? 'Deleted Property' }}
                                    </td>

                                    <!-- VISIT COUNT -->
                                    <td class="p-4 text-center font-bold text-sky-600">
                                        {{ $view->visit_count ?? 1 }}
                                    </td>

                                    <!-- DATE -->
                                    <td class="p-4 text-gray-500 text-xs">
                                        {{ $view->last_viewed_at?->format('d M, Y h:i A') ?? '-' }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-10 text-center text-gray-400">
                                        No Property Views Found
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