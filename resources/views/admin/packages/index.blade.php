<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">
            <div class="bg-white rounded-2xl shadow-lg border p-6">
                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800"> Packages </h2>
                    <a href="{{ route('admin.packages.create') }}" class="bg-black text-white px-5 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                        + Add Package
                    </a>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200 rounded-lg overflow-hidden text-sm">
                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="p-3 text-left">#</th>
                                <th class="p-3 text-left">Package For</th>
                                <th class="p-3 text-left">Package Name</th>
                                <th class="p-3 text-left">Price</th>
                                <th class="p-3 text-left">Duration</th>
                                <th class="p-3 text-left">Status</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($packages as $key => $package)
                                <tr class="hover:bg-gray-50">

                                    <!-- S.NO -->
                                    <td class="p-4 text-gray-500 font-medium">
                                        {{ $key + 1 }}
                                    </td>

                                    @php
                                        if($package->agent_id == 1){
                                            $agent = "Default";
                                        }else{
                                            $ag = App\Models\User::find($package->agent_id);
                                            $agent = $ag->name;
                                        }
                                    @endphp
                                    <td class="p-4">
                                        <div class="font-semibold text-gray-800">
                                            {{ $agent }}
                                        </div>
                                    </td>

                                    <!-- NAME -->
                                    <td class="p-4">
                                        <div class="font-semibold text-gray-800">
                                            {{ $package->name }}
                                        </div>
                                    </td>

                                    <!-- CONTACT -->
                                    <td class="p-4 text-gray-700">
                                        {{ $package->price }}
                                    </td>

                                    <!-- IMAGE -->
                                    <td class="p-4 text-gray-700">
                                        {{ $package->duration_days }}
                                    </td>

                                    <td class="p-4 text-gray-700">
                                        <form action="{{ route('admin.package.updateStatus', $package->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <select name="status"
                                                    onchange="this.form.submit()"
                                                    class="text-xs border border-gray-200 rounded-lg px-2 py-1 bg-white focus:ring-2 focus:ring-sky-200">

                                                @foreach(['draft','active','inactive'] as $status)
                                                    <option value="{{ $status }}" {{ $package->status == $status ? 'selected' : '' }}>
                                                        {{ ucfirst($status) }}
                                                    </option>
                                                @endforeach

                                            </select>
                                        </form>
                                    </td>

                                    <!-- ACTION -->
                                    <td class="p-4 text-right space-x-2">
                                        <a href="{{ route('admin.packages.edit',$package->id) }}"
                                            class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.packages.destroy',$package->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600"
                                                onclick="return confirm('Delete this package?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-10 text-center text-gray-400">
                                        No packages found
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