<x-app-layout>
<div class="bg-gray-50 min-h-screen py-6 px-4">

    <div class="max-w-7xl mx-auto space-y-6">

        <!-- HEADER -->
        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Properties</h2>
                    <p class="text-sm text-gray-500">Manage all your property listings</p>
                </div>

                <div class="flex flex-col md:flex-row gap-3 md:items-center">

                    <!-- SEARCH -->
                    <form method="GET" class="flex items-center gap-2">
                        <div class="relative">
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Search properties..."
                                   class="w-64 border border-gray-200 rounded-xl pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-sky-200 focus:border-sky-300 outline-none">

                            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
                        </div>

                        <button class="bg-gray-900 text-white px-4 py-2 rounded-xl text-sm hover:bg-black transition">
                            Search
                        </button>

                        @if(request('search'))
                            <a href="{{ url()->current() }}"
                               class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-sm transition">
                                Reset
                            </a>
                        @endif
                    </form>

                    <!-- ADD BUTTON -->
                    <a href="{{ route('admin.properties.create') }}"
                       class="bg-sky-600 text-white px-5 py-2 rounded-xl text-sm hover:bg-sky-700 transition shadow-sm">
                        + Add Property
                    </a>

                </div>
            </div>
        </div>


        <!-- TABLE CARD -->
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

            <!-- TABLE WRAPPER -->
            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50 border-b text-gray-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="p-4 text-left">Property</th>
                            <th class="p-4 text-left">Type</th>
                            <th class="p-4 text-left">Agent</th>
                            <th class="p-4 text-left">Location</th>
                            <th class="p-4 text-left">Featured</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($properties as $property)
                        <tr class="hover:bg-gray-50 transition">

                            <!-- PROPERTY -->
                            <td class="p-4">
                                <div class="flex items-center gap-3">

                                    @php
                                        $img = collect($property->image)->firstWhere('is_primary', true);
                                    @endphp

                                    @if($img)
                                        <img src="{{ asset($img['path']) }}"
                                             class="w-12 h-12 rounded-xl object-cover shadow-sm">
                                    @else
                                        {{-- <div class="w-12 h-12 bg-gray-200 rounded-xl"></div> --}}
                                        <img src="https://thumbs.dreamstime.com/b/dummy-neighbor-chat-23372551.jpg"
                                             class="w-12 h-12 rounded-xl object-cover shadow-sm">
                                    @endif

                                    <div>
                                        <div class="font-semibold text-gray-800">
                                            {{ $property->title }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $property->propertyType->name ?? '-' }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <!-- TYPE TAGS -->
                            <td class="p-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($property->space_uses as $space)
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs">
                                            {{ $space->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>

                            <!-- AGENT -->
                            <td class="p-4 text-gray-600">
                                {{ $property->agent->name ?? '-' }}
                            </td>

                            <!-- LOCATION -->
                            <td class="p-4 text-gray-600">
                                <span class="text-gray-500">📍</span>
                                {{ $property->location }}
                            </td>

                            <!-- FEATURED -->
                            <td class="p-4">
                                @if($property->status != "inactive")
                                    @php
                                        $isFeatured = $property->featured_until && \Carbon\Carbon::parse($property->featured_until)->isFuture();
                                    @endphp

                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox"
                                            class="sr-only peer feature-toggle"
                                            data-id="{{ $property->_id }}"
                                            {{ $isFeatured ? 'checked' : '' }}>

                                        <div class="w-10 h-5 bg-gray-300 peer-checked:bg-green-500 rounded-full relative transition">
                                            <div class="absolute left-0.5 top-0.5 w-4 h-4 bg-white rounded-full transition peer-checked:translate-x-5"></div>
                                        </div>
                                    </label>

                                    @if($isFeatured)
                                        <div class="text-xs text-green-600 mt-1">
                                            Active till {{ \Carbon\Carbon::parse($property->featured_until)->format('d M Y') }}
                                        </div>
                                    @endif
                                @endif
                            </td>

                            <!-- STATUS -->
                            <td class="p-4">
                                <form action="{{ route('admin.property.updateStatus', $property->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status"
                                            onchange="this.form.submit()"
                                            class="text-xs border border-gray-200 rounded-lg px-2 py-1 bg-white focus:ring-2 focus:ring-sky-200">

                                        @foreach(['draft','active','pending','sold','rented','inactive','resale'] as $status)
                                            <option value="{{ $status }}" {{ $property->status == $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach

                                    </select>
                                </form>
                            </td>

                            <!-- ACTIONS -->
                            <td class="p-4">
                                <div class="flex justify-end gap-2">

                                    <a href="{{ route('admin.properties.edit', $property->_id) }}"
                                       class="px-3 py-1 bg-sky-500 text-white rounded-lg text-xs hover:bg-sky-600 transition">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.properties.destroy', $property->_id) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button class="px-3 py-1 bg-red-500 text-white rounded-lg text-xs hover:bg-red-600 transition">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center p-10 text-gray-400">
                                No Properties Found
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            @if($properties->hasPages())
            <div class="p-4 border-t bg-gray-50">
                <div class="flex justify-center">
                    {{ $properties->links() }}
                </div>
            </div>
            @endif
        </div>

    </div>
</div>

<div id="featureModal" class="hidden fixed inset-0 z-50 flex items-center justify-center"> <!-- Overlay --> 
    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm"></div> <!-- Modal Box --> 
    <div class="relative bg-gray-900 text-white p-6 rounded-2xl w-80 shadow-2xl border border-gray-700"> 
        <h2 class="text-lg font-semibold mb-4"> ⭐ Set Featured Date </h2> 
        <input type="date" id="featuredDate" min="{{ now()->format('Y-m-d') }}" class="w-full bg-white text-gray-800 border border-gray-300 p-2 rounded focus:ring-2 focus:ring-green-500 outline-none"> 
        <input type="hidden" id="propertyId"> 
        <div class="flex justify-end gap-2 mt-2"> 
            <button onclick="closeModal()" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 hover:text-white rounded transition bg-white text-black"> Cancel </button> 
            <button onclick="saveFeature()" class="px-3 py-1 bg-green-500 hover:bg-green-600 rounded text-white transition"> Save </button> 
        </div> 
    </div> 
</div>
</x-app-layout>
<script>
    let selectedPropertyId = null;

    document.querySelectorAll('.feature-toggle').forEach(toggle => {
        toggle.addEventListener('change', function () {

            selectedPropertyId = this.dataset.id;

            if (this.checked) {
                // OPEN MODAL
                document.getElementById('propertyId').value = selectedPropertyId;
                document.getElementById('featureModal').classList.remove('hidden');
            } else {
                // REMOVE FEATURE directly
                fetch(`/admin/properties/${selectedPropertyId}/feature-remove`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(() => location.reload());
            }

        });
    });

    function closeModal() {
        document.getElementById('featureModal').classList.add('hidden');
    }

    function saveFeature() {

        let date = document.getElementById('featuredDate').value;
        let id = document.getElementById('propertyId').value;

        if (!date) {
            alert("Please select date");
            return;
        }

        fetch(`/admin/properties/${id}/feature`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                featured_until: date
            })
        }).then(() => location.reload());
    }
</script>
