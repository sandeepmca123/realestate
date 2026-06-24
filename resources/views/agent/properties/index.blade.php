<x-app-layout>
<div class="p-6 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto mt-10">

        <div class="bg-white rounded-2xl shadow border p-6">

            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-sm border p-5 mb-6">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Properties
                    </h2>

                    <div class="flex flex-col md:flex-row gap-3 md:items-center">

                        <!-- SEARCH -->
                        <form method="GET" class="flex items-center gap-2">
                            <input type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search title, location, agent..."
                                class="w-64 border rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-sky-200">

                            <button class="bg-black text-white px-4 py-2 rounded-xl text-sm hover:bg-gray-800">
                                Search
                            </button>

                            @if(request('search'))
                                <a href="{{ url()->current() }}"
                                class="px-4 py-2 bg-gray-200 rounded-xl text-sm">
                                    Reset
                                </a>
                            @endif
                        </form>

                        <!-- ADD -->
                        <a href="{{ route('admin.properties.create') }}"
                        class="bg-sky-600 text-white px-5 py-2 rounded-xl text-sm hover:bg-sky-700 transition">
                            + Add Property
                        </a>

                    </div>

                </div>

            </div>

            <!-- Success -->
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-700 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full border border-gray-200 rounded-lg text-sm">

                    <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="p-3 text-left">Image</th>
                            <th class="p-3 text-left">Title</th>
                            <th class="p-3 text-left">Type</th>
                            <th class="p-3 text-left">Space Uses</th>
                            <th class="p-3 text-left w-75">Location</th>
                            <th class="p-2 text-left">Featured</th>
                            <th class="p-2 text-left">Status</th>
                            <th class="p-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($properties as $property)
                        <tr class="hover:bg-gray-50">

                            <!-- Image -->
                            <td class="p-3">
                                @php
                                    $primaryImage = collect($property->image ?? [])->firstWhere('is_primary', true);
                                    $imagePath = $primaryImage['path'] ?? null;
                                @endphp

                                <img src="{{ $imagePath ? asset($imagePath) : 'https://thumbs.dreamstime.com/b/dummy-neighbor-chat-23372551.jpg' }}"
                                    class="w-12 h-12 object-cover rounded" alt="Property Image"
                                >
                            </td>

                            <!-- Title -->
                            <td class="p-3 font-semibold text-gray-800">
                                {{ $property->title }}
                            </td>

                            <!-- Type -->
                            <td class="p-3 text-gray-600">
                                {{ $property->propertyType->name ?? '-' }}
                            </td>

                            <!-- Space Uses -->
                            <td class="p-2">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($property->space_uses as $space)
                                        <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-xs">
                                            {{ $space->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>

                            <!-- Location -->
                            <td class="p-2 text-gray-600">
                                {{ $property->location }}
                            </td>

                            <td class="p-3">
                                @php
                                    $isFeatured = $property->featured_until &&
                                        \Carbon\Carbon::parse($property->featured_until)->isFuture();
                                @endphp

                                @if($property->status != "inactive")

                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input
                                            type="checkbox"
                                            class="sr-only peer feature-toggle"
                                            data-id="{{ $property->_id }}"
                                            {{ $isFeatured ? 'checked' : '' }}
                                        >

                                        <div
                                            class="w-11 h-6 bg-gray-300 rounded-full peer
                                                peer-checked:bg-green-500
                                                after:content-['']
                                                after:absolute
                                                after:top-[2px]
                                                after:left-[2px]
                                                after:bg-white
                                                after:border
                                                after:border-gray-300
                                                after:rounded-full
                                                after:h-5
                                                after:w-5
                                                after:transition-all
                                                peer-checked:after:translate-x-5">
                                        </div>
                                    </label>

                                    @if($isFeatured)
                                        <div class="text-xs text-green-600 mt-1">
                                            Till {{ \Carbon\Carbon::parse($property->featured_until)->format('d M Y') }}
                                        </div>
                                    @endif

                                @else
                                    <span class="text-xs text-gray-400">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="p-3">
                                <form action="{{ route('agent.property.updateStatus', $property->id) }}" method="POST">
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

                            <!-- Actions -->
                            <td class="p-3 text-right space-x-2">
                                <a href="{{ route('agent.properties.edit', $property->_id) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('agent.properties.destroy', $property->_id) }}" method="POST"class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600"
                                        onclick="return confirm('Delete this property?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-10 text-center text-gray-400">
                                No Properties Found
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t">
                {{ $properties->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Full Screen Loader -->
<div
    id="featureLoader"
    class="hidden fixed inset-0 z-[9999] bg-black/40 backdrop-blur-sm flex items-center justify-center"
>
    <div class="bg-white rounded-2xl px-8 py-6 shadow-xl flex flex-col items-center">
        <svg
            class="animate-spin h-10 w-10 text-sky-600"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
        >
            <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
            ></circle>

            <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
            ></path>
        </svg>

        <p class="mt-4 text-gray-700 font-medium">
            Processing...
        </p>
    </div>
</div>
</x-app-layout>

<script src="https://js.stripe.com/v3/"></script>

<script>
    function showLoader() {
        document.getElementById("featureLoader").classList.remove("hidden");
    }

    function hideLoader() {
        document.getElementById("featureLoader").classList.add("hidden");
    }

    document.querySelectorAll(".feature-toggle").forEach(toggle => {

        toggle.addEventListener("change", function () {
            const propertyId = this.dataset.id;

            if (this.checked) {

                showLoader();

                fetch("/agent/stripe/checkout-feature", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        property_id: propertyId
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.url) {
                        window.location.href = data.url;
                        return;
                    }

                    hideLoader();
                    toggle.checked = false;
                    alert("Unable to start payment.");
                })
                .catch(() => {

                    hideLoader();
                    toggle.checked = false;
                    alert("Something went wrong.");

                });
            }

            // OFF -> Remove Featured
            else {
                if (!confirm("Remove featured listing?")) {
                    toggle.checked = true;
                    return;
                }
                showLoader();

                fetch(`/agent/properties/${propertyId}/feature-remove`, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                })
                .then(() => {
                    location.reload();
                })
                .catch(() => {

                    hideLoader();
                    toggle.checked = true;
                    alert("Unable to remove featured listing.");
                });
            }
        });
    });
</script>