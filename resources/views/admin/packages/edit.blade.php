<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-5xl mx-auto mt-10">
            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Edit Package
                    </h2>

                    <a href="{{ route('admin.packages.index') }}" class="text-sm text-gray-600 hover:text-black underline">
                        Back
                    </a>
                </div>

                <form id="packageForm" method="POST" action="{{ route('admin.packages.update', $package->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Package For</label>
                            <select name="agent_id"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                                <option value="">Select</option>
                                <option value="1" {{ $package->agent_id == 1?'selected':'' }}>Default</option>
                                @foreach($agents as $agent)
                                    <option value="{{ $agent->id }}" {{ $package->agent_id == $agent->id?'selected':'' }}>{{ $agent->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_agent"></p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Package Name</label>
                            <input type="text" name="name" value="{{ old('name', $package->name) }}"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black" >
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_name"></p>
                        </div>

                        <!-- PRICE -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Price (₹)</label>
                            <input type="number" name="price" value="{{ old('price', $package->price) }}"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black" >
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_price"></p>
                        </div>

                        <!-- LISTING LIMIT -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Property Listing Limit</label>
                            <input type="number" name="listing_limit" value="{{ old('listing_limit', $package->listing_limit) }}"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black" >
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_listing_limit"></p>
                        </div>

                        <!-- DURATION -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Duration (Days)</label>
                            <input type="number" name="duration_days" value="{{ old('duration_days', $package->duration_days) }}"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black" >
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_duration_days"></p>
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="md:col-span-2">
                            <label class="text-sm font-semibold text-gray-700">Description</label>
                            <textarea name="description" rows="4" class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                                {{ old('description', $package->description) }}
                            </textarea>
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_description"></p>
                        </div>

                        <!-- STATUS -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Status</label>

                            <select name="status" class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                                <option value="active" {{ $package->status == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="inactive" {{ $package->status == 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-end gap-3 mt-8">
                        <a href="{{ route('admin.packages.index') }}" class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                            Cancel
                        </a>

                        <button class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 transition">
                            Update Package
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
<script>
    document.getElementById("packageForm").addEventListener("submit", function(e) {

        let isValid = true;

        // INPUTS
        const name = document.querySelector("[name='name']");
        const agent_id = document.querySelector("[name='agent_id']");
        const price = document.querySelector("[name='price']");
        const listing_limit = document.querySelector("[name='listing_limit']");
        const duration_days = document.querySelector("[name='duration_days']");
        const description = document.querySelector("[name='description']");

        // RESET
        document.querySelectorAll("input, textarea").forEach(el => {
            el.classList.remove("border-red-500");
        });

        document.querySelectorAll("[id^='error_']").forEach(el => {
            el.innerText = "";
            el.classList.add("hidden");
        });

        // HELPERS
        function showError(id, message, input = null) {

            const error = document.getElementById(id);

            if (error) {
                error.innerText = message;
                error.classList.remove("hidden");
            }

            if (input) {
                input.classList.add("border-red-500");
            }

            isValid = false;
        }

        function isNumber(value) {
            return !isNaN(value) && value !== "";
        }

        // PACKAGE NAME
        if (!name.value.trim()) {

            showError(
                "error_name",
                "Package name is required",
                name
            );

        } else if (name.value.trim().length < 3) {

            showError(
                "error_name",
                "Minimum 3 characters required",
                name
            );
        }

        if (!agent_id.value) {
            showError("error_agent", "Select agent is required", agent_id);
        }

        // PRICE
        if (!price.value.trim()) {

            showError(
                "error_price",
                "Price is required",
                price
            );

        } else if (!isNumber(price.value)) {

            showError(
                "error_price",
                "Price must be numeric",
                price
            );

        } else if (parseFloat(price.value) <= 0) {

            showError(
                "error_price",
                "Price must be greater than 0",
                price
            );
        }

        // LISTING LIMIT
        if (!listing_limit.value.trim()) {

            showError(
                "error_listing_limit",
                "Listing limit is required",
                listing_limit
            );

        } else if (!isNumber(listing_limit.value)) {

            showError(
                "error_listing_limit",
                "Listing limit must be numeric",
                listing_limit
            );

        } else if (parseInt(listing_limit.value) <= 0) {

            showError(
                "error_listing_limit",
                "Listing limit must be greater than 0",
                listing_limit
            );
        }

        // DURATION
        if (!duration_days.value.trim()) {

            showError(
                "error_duration_days",
                "Duration is required",
                duration_days
            );

        } else if (!isNumber(duration_days.value)) {

            showError(
                "error_duration_days",
                "Duration must be numeric",
                duration_days
            );

        } else if (parseInt(duration_days.value) <= 0) {

            showError(
                "error_duration_days",
                "Duration must be greater than 0",
                duration_days
            );
        }

        // DESCRIPTION
        if (description.value.trim().length > 20) {

            showError(
                "error_description",
                "Maximum 20 characters required",
                description
            );
        }

        // STOP SUBMIT
        if (!isValid) {

            e.preventDefault();

            const firstError = document.querySelector(".border-red-500");

            if (firstError) {

                firstError.scrollIntoView({
                    behavior: "smooth",
                    block: "center"
                });
            }
        }

    });
</script>