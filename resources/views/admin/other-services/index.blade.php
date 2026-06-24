<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10 px-4">

        <div class="max-w-7xl mx-auto">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">

                <div>
                    <h2 class="text-3xl font-bold text-gray-900">
                        Services
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">
                        Manage all real estate services from here
                    </p>
                </div>

                <a href="{{ route('admin.other-services.create') }}"
                   class="inline-flex items-center gap-2 bg-sky-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow hover:bg-sky-600 transition">
                    + Add Service
                </a>
            </div>

            <!-- SUCCESS -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- TABLE -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="min-w-full text-sm">

                        <!-- HEADER -->
                        <thead class="bg-gray-50 border-b text-xs uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="px-6 py-4 text-left">#</th>
                                <th class="px-6 py-4 text-left">Service</th>
                                <th class="px-6 py-4 text-left">Description</th>
                                <th class="px-6 py-4 text-left">Icon</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>

                        <!-- BODY -->
                        <tbody class="divide-y divide-gray-100">

                            @forelse($services as $key => $service)
                                <tr class="hover:bg-sky-50 transition">

                                    <!-- INDEX -->
                                    <td class="px-6 py-5 font-medium text-gray-500">
                                        {{ $key + 1 }}
                                    </td>

                                    <!-- SERVICE -->
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="font-semibold text-gray-900">
                                                {{ $service->title }}
                                            </div>
                                        </div>
                                    </td>

                                    <!-- DESCRIPTION -->
                                    <td class="px-6 py-5 text-gray-500 max-w-md">
                                        {{ Str::limit($service->description, 80) }}
                                    </td>

                                    <!-- ICON PREVIEW -->
                                    <td class="px-6 py-5">
                                        <div class="w-12 h-12 bg-gray-50 border border-gray-100 rounded-xl flex items-center justify-center">
                                            <span class="text-sky-500 font-semibold text-sm">
                                                {{ $service->icon }}
                                            </span>
                                        </div>
                                    </td>

                                    <!-- ACTIONS -->
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.other-services.edit', $service->_id) }}" class="px-3 py-2 text-xs rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="{{ route('admin.other-services.destroy', $service->_id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this service?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="px-3 py-2 text-xs rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <!-- EMPTY -->
                                <tr>
                                    <td colspan="5" class="py-20 text-center">

                                        <div class="flex flex-col items-center text-gray-400">

                                            <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                                🧩
                                            </div>

                                            <p class="text-sm">No services found</p>

                                            <a href="{{ route('admin.other-services.create') }}"
                                               class="mt-3 text-sky-500 text-sm font-medium hover:underline">
                                                + Create your first service
                                            </a>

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