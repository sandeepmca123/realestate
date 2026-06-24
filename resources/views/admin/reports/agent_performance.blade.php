<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow border p-6">

                <!-- Header -->
                <div class="flex justify-between items-center border-b pb-4 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Agent Performance Report
                    </h2>
                </div>


                <div class="overflow-x-auto">
                    <table class="w-full text-sm">

                        <!-- HEAD -->
                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="p-3 text-left">Agent Name</th>
                                <th class="p-3 text-left">Total Properties</th>
                                <th class="p-3 text-left">Total Inquiries</th>
                                <th class="p-3 text-left">Total Views</th>
                            </tr>
                        </thead>

                        <!-- BODY -->
                        <tbody class="divide-y divide-gray-100">

                            @forelse($report as $item)
                                <tr class="hover:bg-gray-50">

                                    <!-- NAME -->
                                    <td class="p-4 font-semibold text-gray-800">
                                        {{ $item['agent_name'] }}
                                    </td>

                                    <!-- PROPERTIES -->
                                    <td class="p-4 text-gray-700">
                                        {{ $item['total_properties'] }}
                                    </td>

                                    <!-- INQUIRIES -->
                                    <td class="p-4 text-gray-700">
                                        {{ $item['total_inquiries'] }}
                                    </td>

                                    <!-- VIEWS -->
                                    <td class="p-4 text-gray-700">
                                        {{ $item['total_views'] }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-10 text-center text-gray-400">
                                        No Report Data Found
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