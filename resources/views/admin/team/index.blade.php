<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- HEADER -->
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Teams
                    </h2>

                    <div class="flex flex-col md:flex-row gap-3 md:items-center">
                        <form method="GET" class="flex gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search team or agent..."
                                class="w-full md:w-72 border rounded-lg px-4 py-2 focus:ring focus:ring-sky-200">

                            <button class="bg-black text-white px-4 rounded-lg">
                                Search
                            </button>

                            @if(request('search'))
                                <a href="{{ url()->current() }}"
                                class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                                    Reset
                                </a>
                            @endif
                        </form>

                        <a href="{{ route('admin.team.create') }}" class="bg-black text-white px-5 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                            + Add Teams
                        </a>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200 rounded-lg overflow-hidden text-sm">

                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="p-3 text-left">#</th>
                                <th class="p-3 text-left">Image</th>
                                <th class="p-3 text-left">Team Name</th>
                                <th class="p-3 text-left">Agent Name</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($teams as $key => $member)
                                <tr class="hover:bg-gray-50">
                                    <!-- S.NO -->
                                    <td class="p-4 text-gray-500 font-medium">
                                        {{ ($teams->currentPage() - 1) * $teams->perPage() + $key + 1 }}
                                    </td>

                                    <!-- MEMBER -->
                                    <td class="p-4 flex items-center gap-3">

                                        @if($member->photo)
                                            <img src="{{ asset($member->photo) }}" class="w-10 h-10 rounded-full object-cover border">
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-xs text-gray-500">
                                                N/A
                                            </div>
                                        @endif
                                    </td>

                                    <!-- PROFESSION -->
                                    <td class="p-4 text-gray-700">
                                        {{ $member->name }}
                                    </td>

                                    <td class="p-4 text-gray-700">
                                        <div class="font-semibold text-gray-800">
                                            {{ $member->agent->name }}
                                        <div>
                                        <div class="text-xs text-gray-500">
                                            {{ $member->agent->email }}
                                        </div>
                                    </td>

                                    <!-- ACTIONS -->
                                    <td class="p-4 text-right space-x-2">
                                        <a href="{{ route('admin.team.edit',$member->id) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.team.destroy',$member->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600" onclick="return confirm('Delete this member?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-10 text-center text-gray-400">
                                        No team members found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-6">
                    {{ $teams->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>