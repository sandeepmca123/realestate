<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Add Property
                    </h2>

                    <a href="{{ route('admin.properties.index') }}"
                       class="text-sm text-gray-600 hover:text-black underline">
                        Back
                    </a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="propertyForm" method="POST" action="{{ route('admin.properties.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- TITLE -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Title</label>
                            <input type="text" name="title" class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black"
                                placeholder="Enter property title">
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_title"></p>
                        </div>

                        <!-- AGENT -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Agent</label>
                            <select name="agent_id"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                                <option value="">Select Agent</option>
                                @foreach($agents as $agent)
                                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_agent"></p>
                        </div>

                        <!-- PROPERTY TYPE -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Property Type</label>
                            <select name="property_type_id" id="property_type_select"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                                <option value="">Select Type</option>
                                @foreach($propertyTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_type"></p>
                        </div>

                        <!-- STATUS -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Property Status</label>
                            <select name="property_status_id" id="property_status"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                                <option value="">Select Status</option>
                            </select>
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_status"></p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Land Size</label>

                            <div class="flex gap-2 mt-1">
                                <input type="text" name="land_size"
                                    class="w-3/4 border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-black focus:outline-none"
                                    placeholder="Enter size (e.g. 500)">

                                <select name="land_size_unit" id="land_size_unit"
                                    class="w-1/4 border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-black focus:outline-none" >
                                    <option value="SqFt" selected>SqFt</option>
                                    <option value="Marla">Marla</option>
                                    <option value="Gaj">Gaj</option>
                                </select>
                            </div>
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_land"></p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Building Size</label>

                            <div class="flex gap-2 mt-1">
                                <input type="text" name="building_size"
                                    class="w-3/4 border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-black focus:outline-none"
                                    placeholder="Enter size (e.g. 500)">

                                <select name="building_size_unit" id="building_size_unit"
                                    class="w-1/4 border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-black focus:outline-none" >
                                    <option value="SqFt" selected>SqFt</option>
                                    <option value="Marla">Marla</option>
                                    <option value="Gaj">Gaj</option>
                                </select>
                            </div>
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_building"></p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Total Available Size</label>

                            <div class="flex gap-2 mt-1">
                                <input type="text" class="w-3/4 border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-black focus:outline-none"
                                    name="total_space_available" placeholder="Enter size (e.g. 500)">

                                <select name="total_size_unit" id="total_size_unit"
                                    class="w-1/4 border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-black focus:outline-none" >
                                    <option value="SqFt" selected>SqFt</option>
                                    <option value="Marla">Marla</option>
                                    <option value="Gaj">Gaj</option>
                                </select>
                            </div>
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_total"></p>
                        </div>
                    </div>

                    <!-- MAP -->
                    <div class="border-t mt-6 pt-6 space-y-6">
                        <!-- Location Section -->
                        <div class="bg-white p-6 rounded-2xl border border-gray-100 ">
                            <h3 class="text-xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
                                📍 Location Details
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <!-- LOCATION -->
                                <div>
                                <label class="text-sm font-medium text-gray-600">Location</label>
                                <input
                                    type="text"
                                    name="location"
                                    id="locationInput"
                                    placeholder="Enter location"
                                    class="w-full mt-2 px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition"
                                />
                                <p class="text-red-500 text-xs mt-1 hidden" id="error_location"></p>
                                </div>

                                <!-- ADDITIONAL -->
                                <div>
                                <label class="text-sm font-medium text-gray-600">Additional Details</label>
                                <input
                                    type="text"
                                    name="additional_location"
                                    id="additional_locationInput"
                                    placeholder="Plot, Street, House No. or Landmark"
                                    class="w-full mt-2 px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition"
                                />
                                <p class="text-red-500 text-xs mt-1 hidden" id="error_additional_location"></p>
                                </div>

                                <!-- ZIP -->
                                <div>
                                <label class="text-sm font-medium text-gray-600">Zip Code</label>
                                <input
                                    type="text"
                                    name="zip_code"
                                    id="zip_codeInput"
                                    placeholder="e.g. 302001"
                                    class="w-full mt-2 px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition"
                                />
                                <p class="text-red-500 text-xs mt-1 hidden" id="error_zip_code"></p>
                                </div>

                                <!-- CITY -->
                                <div>
                                <label class="text-sm font-medium text-gray-600">City</label>
                                <input
                                    type="text"
                                    name="city"
                                    id="cityInput"
                                    placeholder="e.g. Jaipur"
                                    class="w-full mt-2 px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition"
                                />
                                <p class="text-red-500 text-xs mt-1 hidden" id="error_city"></p>
                                </div>

                                <!-- COUNTRY -->
                                <div>
                                <label class="text-sm font-medium text-gray-600">Country</label>
                                <input
                                    type="text"
                                    name="country"
                                    id="countryInput"
                                    placeholder="e.g. India"
                                    class="w-full mt-2 px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition"
                                />
                                <p class="text-red-500 text-xs mt-1 hidden" id="error_country"></p>
                                </div>

                            </div>
                            </div>

                        <!-- Map Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Map Location</h3>
                            <div id="map" class="h-[350px] w-full rounded-xl border shadow-sm"></div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <label class="text-sm text-gray-600">Latitude</label>
                                    <input type="text" name="latitude" id="latitude"
                                        class="w-full border border-gray-300 p-3 rounded-xl mt-1 bg-gray-50"
                                        placeholder="Auto-filled" readonly>
                                </div>

                                <div>
                                    <label class="text-sm text-gray-600">Longitude</label>
                                    <input type="text" name="longitude" id="longitude"
                                        class="w-full border border-gray-300 p-3 rounded-xl mt-1 bg-gray-50"
                                        placeholder="Auto-filled" readonly>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- PRICE SECTION -->
                    <div class="mt-6 border-t pt-6">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">Pricing</h3>

                        <div id="sale_only_fields" class="hidden grid grid-cols-1 md:grid-cols-2 gap-6">
                            <input type="text" id="sale_price" name="price"
                                class="border border-gray-300 p-3 rounded-lg"
                                placeholder="Sale Price">

                            <input type="text" id="cap_rate" name="cap_rate"
                                class="border border-gray-300 p-3 rounded-lg bg-gray-100"
                                placeholder="Cap Rate %" readonly>
                        </div>

                        <div id="rent_container" class="hidden mt-4">
                            <input type="text" id="monthly_rent" name="monthly_rent"
                                class="w-full border border-gray-300 p-3 rounded-lg"
                                placeholder="Monthly Rent">
                        </div>

                        <div id="expenses_container" class="hidden mt-4">
                            <input type="text" id="annual_expenses" name="annual_expenses"
                                class="w-full border border-gray-300 p-3 rounded-lg"
                                placeholder="Annual Expenses">
                        </div>
                    </div>

                    <!-- SPACE USE -->
                    <div class="mt-6">
                        <h3 class="text-lg font-bold mb-3">Space Use</h3>
                        <div class="space-use-container grid grid-cols-2 md:grid-cols-3 gap-3"></div>
                        <p class="text-red-500 text-sm mt-1 hidden" id="error_space"></p>
                    </div>

                    <!-- NEARBY -->
                    <div class="mt-6">
                        <h3 class="text-lg font-bold mb-3">Nearby</h3>
                        <div id="nearby-wrapper"></div>

                        <button type="button" id="add-nearby"
                            class="mt-3 bg-black text-white px-4 py-2 rounded-lg">
                            + Add Nearby
                        </button>
                    </div>

                    <div class="mt-6 border border-gray-200 rounded-xl p-4 bg-white">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Year of Built
                        </label>
                        <input type="text" name="year_built" class="w-full border border-gray-300 p-3 rounded-lg" placeholder="Year Built">
                    </div>

                    <!-- FEATURES -->
                    <div class="mt-6 border border-gray-200 rounded-xl p-4 bg-white">

                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Building Features
                        </label>

                        <!-- DEFAULT CHECKBOX FEATURES -->
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-4" id="customFeatures">

                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="building_features[]" value="Lift"
                                    class="rounded border-gray-300">
                                <span class="text-sm">Lift</span>
                            </label>

                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="building_features[]" value="Security"
                                    class="rounded border-gray-300">
                                <span class="text-sm">Security</span>
                            </label>

                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="building_features[]" value="Power Backup"
                                    class="rounded border-gray-300">
                                <span class="text-sm">Power Backup</span>
                            </label>

                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="building_features[]" value="Water Supply"
                                    class="rounded border-gray-300">
                                <span class="text-sm">Water Supply</span>
                            </label>

                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="building_features[]" value="Gym"
                                    class="rounded border-gray-300">
                                <span class="text-sm">Gym</span>
                            </label>

                        </div>

                        <!-- CUSTOM FEATURE ADD -->
                        <div class="flex gap-3">
                            <input type="text" id="customFeature"
                                class="w-full border border-gray-300 p-3 rounded-lg"
                                placeholder="Add custom feature">

                            <button type="button" id="addFeatureBtn"
                                class="px-4 py-2 bg-black text-white rounded-lg">
                                Add
                            </button>
                        </div>
                    </div>
                    <div class="mt-6">
                        <label class="font-semibold">Investment Highlights</label>
                        <textarea id="highlights" name="highlights"
                            class="w-full border border-gray-300 p-3 rounded-lg mt-2 editor"></textarea>
                        <p class="text-red-500 text-sm mt-1 hidden" id="error_highlights"></p>
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="mt-6">
                        <label class="font-semibold">Executive Summary</label>
                        <textarea id="description" name="description"
                            class="w-full border border-gray-300 p-3 rounded-lg mt-2 editor"></textarea>
                        <p class="text-red-500 text-sm mt-1 hidden" id="error_description"></p>
                    </div>

                    <div class="mt-6">
                        <label class="font-semibold">Property Overview</label>
                        <textarea id="property_overview" name="property_overview"
                            class="w-full border border-gray-300 p-3 rounded-lg mt-2 editor"></textarea>
                        <p class="text-red-500 text-sm mt-1 hidden" id="error_property_overview"></p>
                    </div>

                    <div class="mt-6">
                        <label class="font-semibold">About Owner</label>
                        <textarea id="about_owner" name="about_owner"
                            class="w-full border border-gray-300 p-3 rounded-lg mt-2 editor"></textarea>
                        <p class="text-red-500 text-sm mt-1 hidden" id="error_about_owner"></p>
                    </div>

                    <!-- IMAGES -->
                    <div class="mt-6">
                        <label class="font-semibold">Images</label>
                        <input type="file" name="images[]" multiple
                            class="w-full border border-gray-300 p-3 rounded-lg mt-2">
                        <p class="text-red-500 text-sm mt-1 hidden" id="error_images"></p>
                        <div id="imagePreview" class="grid grid-cols-3 gap-3 mt-4"></div>
                    </div>

                    <div class="mb-4">

                        <label class="block font-semibold mb-2">Parking Available?</label>

                        <div class="flex gap-4">
                            <!-- YES -->
                            <label class="flex items-center gap-2">
                                <input type="radio" name="parking_available" id="parking_yes" value="1">
                                Yes
                            </label>

                            <!-- NO -->
                            <label class="flex items-center gap-2">
                                <input type="radio" name="parking_available" id="parking_no" value="0" checked>
                                No
                            </label>
                        </div>

                        <!-- RATIO BOX -->
                        <div id="parking_ratio_box" class="mt-3" style="display:none;">
                            <label class="block mb-1">Parking Ratio</label>
                            <input type="number" step="0.1" name="parking_ratio" placeholder="e.g. 2.5" class="border p-2 w-full rounded" />
                        </div>

                    </div>

                    <!-- Dynamic Filters -->
                    <div id="filters-container" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-end gap-3 mt-8 border-t pt-5">
                        <a href="{{ route('admin.properties.index') }}"
                           class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                            Cancel
                        </a>

                        <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                            Save Property
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD-5EHYR_BK19i4x7gASRqFx0qvVW0u28w&libraries=places&callback=initMap"></script>

<script>
    function initMapAndAutocomplete() {

        const get = (id) => document.getElementById(id);

        const locationInput = get("locationInput");
        const cityInput = get("cityInput");
        const countryInput = get("countryInput");
        const zipInput = get("zip_codeInput");
        const latitudeInput = get("latitude");
        const longitudeInput = get("longitude");
        const mapEl = get("map");

        if (!mapEl || typeof google === "undefined") return;

        // =======================
        // INIT MAP
        // =======================
        let map = new google.maps.Map(mapEl, {
            center: { lat: 28.6139, lng: 77.2090 },
            zoom: 5,
        });

        let marker;
        const geocoder = new google.maps.Geocoder();

        // =======================
        // MAP CLICK
        // =======================
        map.addListener("click", (e) => {
            placeMarker(e.latLng);
        });

        function placeMarker(latLng) {

            if (marker) {
                marker.setMap(null);
            }

            marker = new google.maps.Marker({
                position: latLng,
                map: map,
            });

            latitudeInput.value = latLng.lat();
            longitudeInput.value = latLng.lng();

            geocoder.geocode(
                {
                    location: {
                        lat: latLng.lat(),
                        lng: latLng.lng()
                    }
                },
                (results, status) => {

                    if (status === "OK" && results[0]) {

                        let city = "";
                        let country = "";
                        let zip = "";

                        results[0].address_components.forEach(component => {

                            if (component.types.includes("locality")) {
                                city = component.long_name;
                            }

                            if (
                                component.types.includes("administrative_area_level_1") &&
                                !city
                            ) {
                                city = component.long_name;
                            }

                            if (component.types.includes("country")) {
                                country = component.long_name;
                            }

                            if (component.types.includes("postal_code")) {
                                zip = component.long_name;
                            }
                        });

                        locationInput.value = results[0].formatted_address;
                        cityInput.value = city;
                        countryInput.value = country;
                        zipInput.value = zip;
                    }
                }
            );
        }

        // =======================
        // AUTOCOMPLETE
        // =======================
        if (locationInput) {

            const autocomplete = new google.maps.places.Autocomplete(
                locationInput,
                {
                    types: ["geocode"],
                }
            );

            autocomplete.addListener("place_changed", function () {

                const place = autocomplete.getPlace();

                if (!place.geometry) return;

                const location = place.geometry.location;

                map.panTo(location);
                map.setZoom(15);

                placeMarker(location);

                let city = "";
                let country = "";
                let zip = "";

                if (place.address_components) {

                    place.address_components.forEach(component => {

                        if (component.types.includes("locality")) {
                            city = component.long_name;
                        }

                        if (
                            component.types.includes("administrative_area_level_1") &&
                            !city
                        ) {
                            city = component.long_name;
                        }

                        if (component.types.includes("country")) {
                            country = component.long_name;
                        }

                        if (component.types.includes("postal_code")) {
                            zip = component.long_name;
                        }
                    });
                }

                cityInput.value = city;
                countryInput.value = country;
                zipInput.value = zip;
            });
        }
    }

    window.onload = initMapAndAutocomplete;
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        /* =============================
            SAFE ELEMENT HELPER
        ============================== */
        const $ = (id) => document.getElementById(id);

        /* =============================
            BUILDING FEATURES (FIXED)
        ============================== */
        const featureInput = $("customFeature");
        const featureBtn = $("addFeatureBtn");
        const featureContainer = $("customFeatures");

        function addFeature() {
            let value = featureInput.value.trim();

            if (!value) return;

            let label = document.createElement("label");
            label.className = "flex items-center gap-2";

            label.innerHTML = `
                <input type="checkbox" name="building_features[]" value="${value}" checked class="rounded border-gray-300">
                <span class="text-sm">${value}</span>
                <button type="button" class="text-red-500 remove-feature">×</button>
            `;

            featureContainer.appendChild(label);
            featureInput.value = "";
        }

        // click handler
        featureBtn?.addEventListener("click", addFeature);

        // remove handler (dynamic)
        document.addEventListener("click", function (e) {
            if (e.target.classList.contains("remove-feature")) {
                e.target.parentElement.remove();
            }
        });

        /* =============================
            PROPERTY TYPE -> STATUS
        ============================== */
        const propertyTypeSelect = document.querySelector('select[name="property_type_id"]');
        const propertyStatusSelect = $("property_status");
        const spaceUseContainer = document.querySelector(".space-use-container");
        var sectionId = "";

        if (propertyTypeSelect && propertyStatusSelect) {
            propertyTypeSelect.addEventListener("change", function () {

                let typeId = this.value;

                propertyStatusSelect.innerHTML = '<option>Loading...</option>';
                spaceUseContainer.innerHTML = "";

                if (!typeId) {
                    propertyStatusSelect.innerHTML = '<option>Select Type First</option>';
                    return;
                }

                sectionId = typeId;

                fetch(`/admin/get-categories-by-typee?property_type_id=${typeId}`)
                    .then(r => r.json())
                    .then(data => {
                        propertyStatusSelect.innerHTML = '<option>Select Status</option>';

                        data.forEach(status => {
                            const id = status._id?.$oid || status._id || status.id;
                            propertyStatusSelect.innerHTML += `<option value="${id}">${status.name}</option>`;
                        });
                    })
                    .catch(console.error);
            });
        }

        /* =============================
            STATUS -> SPACE USE
        ============================== */
        if (propertyStatusSelect) {
            propertyStatusSelect.addEventListener("change", function () {

                let statusId = this.value;

                if (!statusId) {
                    spaceUseContainer.innerHTML = "";
                    return;
                }

                spaceUseContainer.innerHTML = "<p class='text-sm text-gray-500'>Loading...</p>";

                fetch(`/admin/get-category-uses-by-subCat?section_id=${sectionId}&property_subCat_id=${statusId}`)
                    .then(r => r.json())
                    .then(data => {

                        let spaceUses = Array.isArray(data) ? data : (data.data || []);

                        spaceUseContainer.innerHTML = "";

                        spaceUses.forEach(space => {
                            const id = space._id?.$oid || space._id || space.id;

                            spaceUseContainer.insertAdjacentHTML("beforeend", `
                                <label class="flex items-center gap-2 border p-2 rounded text-sm">
                                    <input type="checkbox" class="space-checkbox" name="space_use_id[]" value="${id}">
                                    ${space.name}
                                </label>
                            `);
                        });
                    })
                    .catch(err => {
                        console.error(err);
                        spaceUseContainer.innerHTML = "Error loading space uses";
                    });
            });
        }

        /* =============================
            NEARBY LOGIC
        ============================== */
        function applyNearby(row) {
            const input = row.querySelector(".nearby-input");
            const dist = row.querySelector(".nearby-distance");
            const remove = row.querySelector(".remove-nearby");

            if (input) {
                input.addEventListener("input", function () {
                    if (this.value.trim() !== "") {
                        dist.style.display = "block";
                    } else {
                        dist.style.display = "none";
                        dist.value = "";
                    }
                });
            }

            if (remove) {
                remove.addEventListener("click", () => row.remove());
            }
        }

        document.querySelectorAll(".nearby-row").forEach(applyNearby);

        const addNearbyBtn = $("add-nearby");
        const nearbyWrapper = $("nearby-wrapper");

        if (addNearbyBtn && nearbyWrapper) {
            addNearbyBtn.addEventListener("click", function () {

                const row = document.createElement("div");
                row.className = "nearby-row grid md:grid-cols-3 gap-3 mb-3";

                row.innerHTML = `
                    <input type="text" name="nearby_name[]" class="nearby-input border p-2 rounded" placeholder="Nearby">
                    <input type="text" name="nearby_distance[]" class="nearby-distance border p-2 rounded hidden" placeholder="KM">
                    <button type="button" class="remove-nearby bg-red-500 text-white px-3 py-2 rounded">Remove</button>
                `;

                nearbyWrapper.appendChild(row);
                applyNearby(row);
            });
        }

        /* =============================
            PARKING TOGGLE
        ============================== */
        const parkingYes = $("parking_yes");
        const parkingNo = $("parking_no");
        const ratioBox = $("parking_ratio_box");

        function toggleParking() {
            if (!ratioBox) return;
            ratioBox.style.display = parkingYes?.checked ? "block" : "none";
        }

        parkingYes?.addEventListener("change", toggleParking);
        parkingNo?.addEventListener("change", toggleParking);
        toggleParking();

        /* =============================
            SALE / RENT TOGGLE + CAP RATE
        ============================== */
        const typeSelect = $("property_type_select");
        const sale = $("sale_only_fields");
        const rent = $("rent_container");
        const exp = $("expenses_container");

        const price = $("sale_price");
        const monthly = $("monthly_rent");
        const expense = $("annual_expenses");
        const cap = $("cap_rate");

        function updateCap() {
            const p = parseFloat(price?.value || 0);
            const r = parseFloat(monthly?.value || 0);
            const e = parseFloat(expense?.value || 0);

            if (p && r) {
                cap.value = (((r * 12 - e) / p) * 100).toFixed(2);
            } else {
                cap.value = "";
            }
        }

        [price, monthly, expense].forEach(el => {
            el?.addEventListener("input", updateCap);
        });

        typeSelect?.addEventListener("change", function () {

            const text = this.options[this.selectedIndex]?.text?.toLowerCase() || "";

            if (text.includes("sale")) {
                sale.style.display = "grid";
                rent.style.display = "block";
                exp.style.display = "block";
            } else if (text.includes("rent") || text.includes("lease")) {
                sale.style.display = "none";
                rent.style.display = "block";
                exp.style.display = "none";
            } else {
                sale.style.display = "none";
                rent.style.display = "none";
                exp.style.display = "none";
            }
        });

        /* =============================
            IMAGE PREVIEW
        ============================== */
        const imageInput = $("imageInput");
        const preview = $("imagePreview");

        imageInput?.addEventListener("change", function () {

            preview.innerHTML = "";

            Array.from(this.files).forEach((file, i) => {

                const reader = new FileReader();

                reader.onload = e => {
                    preview.innerHTML += `
                        <div class="border p-2 rounded">
                            <img src="${e.target.result}" class="h-32 w-full object-cover rounded">
                            <label class="text-xs flex items-center gap-2 mt-2">
                                <input type="radio" name="primary_image" value="${i}" ${i === 0 ? "checked" : ""}>
                                Primary
                            </label>
                        </div>
                    `;
                };

                reader.readAsDataURL(file);
            });
        });
    });
</script>
<script>
    document.getElementById("propertyForm").addEventListener("submit", function (e) {

        let isValid = true;

        const $ = (id) => document.getElementById(id);

        // inputs
        const title = document.querySelector("[name='title']");
        const agent_id = document.querySelector("[name='agent_id']");
        const type = document.querySelector("[name='property_type_id']");
        const status = document.querySelector("[name='property_status_id']");
        const land = document.querySelector("[name='land_size']");
        const building = document.querySelector("[name='building_size']");
        const total_space_available = document.querySelector("[name='total_space_available']");
        const zip_codeInput = document.querySelector("[name='zip_code']");
        const city = document.querySelector("[name='city']");
        const country = document.querySelector("[name='country']");
        const lat = document.querySelector("[name='latitude']");
        const lng = document.querySelector("[name='longitude']");
        const images = document.querySelector("[name='images[]']");
        const highlights = document.querySelector("#highlights");
        const description = document.querySelector("#description");
        const property_overview = document.querySelector("#property_overview");
        const about_owner = document.querySelector("#about_owner");

        // RESET ERRORS
        function resetError(id) {
            let el = $(id);
            if (el) {
                el.innerText = "";
                el.classList.add("hidden");
            }
        }

        function showError(id, msg, input) {
            let el = $(id);
            if (el) {
                el.innerText = msg;
                el.classList.remove("hidden");
            }
            if (input) input.classList.add("border-red-500");
            isValid = false;
        }

        document.querySelectorAll("input, select").forEach(i => {
            i.classList.remove("border-red-500");
        });

        resetError("error_title");
        resetError("error_agent");
        resetError("error_type");
        resetError("error_status");
        resetError("error_land");
        resetError("error_building");
        resetError("error_total");
        resetError("error_zip_code");
        resetError("error_city");
        resetError("error_country");
        resetError("error_location");
        resetError("error_images");
        resetError("error_space");
        resetError("error_highlights");
        resetError("error_description");
        resetError("error_property_overview");
        resetError("error_about_owner");

        // TITLE
        if (!title.value.trim()) {
            showError("error_title", "Title is required", title);
        }

        // TYPE
        if (!agent_id.value) {
            showError("error_agent", "Select agent is required", agent_id);
        }

        // TYPE
        if (!type.value) {
            showError("error_type", "Property type is required", type);
        }

        // STATUS
        if (!status.value) {
            showError("error_status", "Property status is required", status);
        }

        // Zip
        if (!zip_codeInput.value || isNaN(zip_codeInput.value)) {
            showError("error_zip_code", "Valid zip code required", zip_codeInput);
        }

        // LAND SIZE
        if (!land.value || isNaN(land.value)) {
            showError("error_land", "Valid land size required", land);
        }

        if (!building.value || isNaN(building.value)) {
            showError("error_building", "Valid building size required", building);
        }

        if (!total_space_available.value || isNaN(total_space_available.value)) {
            showError("error_total", "Valid total space size required", total_space_available);
        }

        // CITY
        if (!city.value.trim()) {
            showError("error_city", "City is required", city);
        }

        // COUNTRY
        if (!country.value.trim()) {
            showError("error_country", "Country is required", country);
        }

        // LOCATION
        if (!lat.value || !lng.value) {
            showError("error_location", "Please select location on map", lat);
        }

        if (!highlights.value.trim()) {
            showError("error_highlights", "Investment highlights is required", highlights);
        }

        if (!description.value.trim()) {
            showError("error_description", "Description is required", description);
        }

        if (!property_overview.value.trim()) {
            showError("error_property_overview", "Property overview is required");
        }

        if (!about_owner.value.trim()) {
            showError("error_about_owner", "Owner details are required");
        }

        // SPACE USE
        let checked = false;
        space.forEach(cb => {
            if (cb.checked) checked = true;
        });

        if (!checked) {
            showError("error_space", "Select at least one space use");
        }

        // IMAGES
        if (!images || images.files.length === 0) {
            showError("error_images", "At least one image required");
        } else {

            let allowed = ["image/jpeg","image/png","image/jpg","image/gif"];

            for (let f of images.files) {

                if (!allowed.includes(f.type)) {
                    showError("error_images", "Invalid image type");
                    break;
                }

                if (f.size > 5 * 1024 * 1024) {
                    showError("error_images", "Image must be under 5MB");
                    break;
                }
            }
        }

        if (!isValid) e.preventDefault();

    });

</script>