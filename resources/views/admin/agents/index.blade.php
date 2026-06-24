<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">
            <div class="bg-white rounded-2xl shadow-lg border p-6">
                <!-- HEADER -->
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6 border-b pb-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            Agents
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Total Agents: {{ $agents->total() }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3 w-full lg:w-auto">

                        <form method="GET" class="flex items-center gap-2 flex-1 lg:flex-none">

                            <div class="relative">
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Search name, email, phone..."
                                    class="w-72 border border-gray-300 rounded-xl pl-4 pr-4 py-2.5 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none"
                                >
                            </div>

                            <button
                                type="submit"
                                class="bg-black text-white px-4 py-2.5 rounded-xl hover:bg-gray-800 transition">
                                Search
                            </button>

                            @if(request('search'))
                                <a href="{{ route('admin.agents.index') }}"
                                class="px-4 py-2.5 bg-gray-200 rounded-xl hover:bg-gray-300 transition">
                                    Reset
                                </a>
                            @endif

                        </form>

                        <a href="{{ route('admin.agents.create') }}"
                        class="bg-black text-white px-5 py-2.5 rounded-xl text-sm hover:bg-gray-800 transition whitespace-nowrap">
                            + Add Agent
                        </a>

                    </div>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200 rounded-lg overflow-hidden text-sm">
                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="p-3 text-left">#</th>
                                <th class="p-3 text-left">Agent</th>
                                <th class="p-3 text-left">Contact</th>
                                <th class="p-3 text-left">Image</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($agents as $key => $agent)
                                <tr class="hover:bg-gray-50">

                                    <!-- S.NO -->
                                    <td class="p-4 text-gray-500 font-medium">
                                        {{ $key + 1 }}
                                    </td>

                                    <!-- NAME -->
                                    <td class="p-4">
                                        <div class="font-semibold text-gray-800">
                                            {{ $agent->name }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $agent->email }}
                                        </div>
                                    </td>

                                    <!-- CONTACT -->
                                    <td class="p-4 text-gray-700">
                                        {{ $agent->phone }}
                                    </td>

                                    <!-- IMAGE -->
                                    <td class="p-4">
                                        @if($agent->img)
                                            <img src="{{ asset('public/'.$agent->img) }}" class="w-10 h-10 rounded-full object-cover border">
                                        @else
                                            <div class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-200 text-gray-500 text-xs">
                                                N/A
                                            </div>
                                        @endif
                                    </td>

                                    <!-- ACTION -->
                                    <td class="p-4 text-right space-x-2">
                                        <a href="{{ route('admin.agents.show',$agent->id) }}"
                                            class="bg-gray-500 text-white px-3 py-1 rounded text-xs hover:bg-gray-600">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.agents.edit',$agent->id) }}"
                                            class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.agents.destroy',$agent->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600"
                                                onclick="return confirm('Delete this agent?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-10 text-center text-gray-400">
                                        No agents found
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