<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Buyer Management
                    </h2>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200 rounded-lg overflow-hidden text-sm">

                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="p-3 text-left">#</th>
                                <th class="p-3 text-left">Buyer Name</th>
                                <th class="p-3 text-left">Email</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($buyers as $key => $buyer)

                                <tr class="hover:bg-gray-50">

                                    <!-- S.NO -->
                                    <td class="p-4 text-gray-500 font-medium">
                                        {{ $key + 1 }}
                                    </td>

                                    <!-- NAME -->
                                    <td class="p-4 font-semibold text-gray-800">
                                        {{ $buyer->name }}
                                    </td>

                                    <!-- EMAIL -->
                                    <td class="p-4 text-gray-600">
                                        {{ $buyer->email }}
                                    </td>

                                    <!-- ACTION -->
                                    <td class="p-4 text-right">

                                        <form action="{{ route('admin.buyers.destroy',$buyer->id) }}"
                                              method="POST"
                                              class="inline">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600"
                                                onclick="return confirm('Delete this buyer?')">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="p-10 text-center text-gray-400">
                                        No buyers found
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