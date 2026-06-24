<!-- Without sataus code  -->
    <!-- <div class="p-6 max-w-5xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">All Space Uses</h2>

            <a href="{{ route('admin.space-uses.create') }}"
               class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow transition">
                + Add New Space Use
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 border-l-4 border-green-500 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-lg border border-gray-200 shadow-sm">
            <table class="min-w-full bg-white">

                <thead class="bg-gray-50">
                    <tr class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        <th class="py-3 px-4 border-b">Icon</th>
                        <th class="py-3 px-4 border-b">Name</th>
                        <th class="py-3 px-4 border-b">Property Status</th>
                        <th class="py-3 px-4 border-b text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @foreach($spaceUses as $spaceUse)
                    <tr>

                        <td class="py-4 px-4">
                            @if($spaceUse->icon)
                                <img src="{{ asset('storage/'.$spaceUse->icon) }}" class="w-10 h-10 object-cover rounded">
                            @endif
                        </td>

                        <td class="py-4 px-4 font-medium text-gray-900">
                            {{ $spaceUse->name }}
                        </td>

                        <td class="py-4 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $spaceUse->propertyType->name ?? 'Not Set' }}
                            </span>
                        </td>

                        <td class="py-4 px-4 text-right space-x-2">

                            <a href="{{ route('admin.space-uses.edit', $spaceUse->id) }}"
                               class="inline-block px-3 py-1 bg-amber-500 hover:bg-amber-600 text-white text-sm rounded transition">
                                Edit
                            </a>

                            <form action="{{ route('admin.space-uses.destroy', $spaceUse->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Are you sure you want to delete this?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded transition">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        @if($spaceUses->isEmpty())
            <div class="text-center py-10 text-gray-500">
                No space uses found. Start by adding one!
            </div>
        @endif

    </div> -->


    <x-app-layout>
    <div class="p-6 max-w-6xl mx-auto"> <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">All Space Uses</h2>
            <a href="{{ route('admin.space-uses.create') }}"
               class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow transition">
                + Add New Space Use
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 border-l-4 border-green-500 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-lg border border-gray-200 shadow-sm">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-50">
                    <tr class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        <th class="py-3 px-4 border-b">Icon</th>
                        <th class="py-3 px-4 border-b">Name</th>
                        <th class="py-3 px-4 border-b">Type (Sale/Lease)</th>
                        <th class="py-3 px-4 border-b">Status (Category)</th> <th class="py-3 px-4 border-b text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @foreach($spaceUses as $spaceUse)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-4 px-4">
                            @if($spaceUse->icon)
                                <img src="{{ asset('storage/'.$spaceUse->icon) }}" class="w-10 h-10 object-cover rounded border">
                            @else
                                <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center text-[10px] text-gray-400">No Icon</div>
                            @endif
                        </td>

                        <td class="py-4 px-4 font-medium text-gray-900">
                            {{ $spaceUse->name }}
                        </td>

                        <td class="py-4 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border">
                                {{ $spaceUse->propertyType->name ?? 'Not Set' }}
                            </span>
                        </td>

                        <td class="py-4 px-4">
                            @if($spaceUse->propertyStatus)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ $spaceUse->propertyStatus->name }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400 italic">No Status</span>
                            @endif
                        </td>

                        <td class="py-4 px-4 text-right space-x-2">
                            <a href="{{ route('admin.space-uses.edit', $spaceUse->id) }}"
                               class="inline-block px-3 py-1 bg-amber-500 hover:bg-amber-600 text-white text-sm rounded transition shadow-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.space-uses.destroy', $spaceUse->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Are you sure you want to delete this?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded transition shadow-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($spaceUses->isEmpty())
            <div class="text-center py-10 text-gray-500 bg-white border border-t-0 rounded-b-lg">
                No space uses found. Start by adding one!
            </div>
        @endif
    </div>
</x-app-layout>