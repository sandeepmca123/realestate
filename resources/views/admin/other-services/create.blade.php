<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- Header -->
                <div class="border-b pb-4 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Add New Service
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Create a new service for your platform
                    </p>
                </div>

                <!-- Errors -->
                @if($errors->any())
                    <div class="mb-6 bg-red-100 text-red-700 border border-red-300 px-4 py-3 rounded-lg text-sm">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('admin.other-services.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Title -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Title
                        </label>
                        <input type="text"
                               name="title"
                               value="{{ old('title') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 focus:outline-none"
                               placeholder="Service title">
                    </div>

                    <!-- Description -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea name="description"
                                  rows="4"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 focus:outline-none"
                                  placeholder="Write service description...">{{ old('description') }}</textarea>
                    </div>

                    <!-- ICON SELECT -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Select Service Icon
                        </label>

                        <select id="iconSelect" name="icon" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500">
                            <option value="">-- Choose Icon --</option>

                            @foreach([
                                ['FaHome','🏠 Home'],
                                ['FaBuilding','🏢 Building'],
                                ['FaChartLine','📈 Growth'],
                                ['FaCogs','⚙️ Settings'],
                                ['FaLightbulb','💡 Idea'],
                                ['FaFileAlt','📄 Document'],
                                ['FaHandshake','🤝 Deal'],
                                ['FaDraftingCompass','📐 Plan'],
                                ['FaPercentage','💰 ROI'],
                            ] as $icon)

                                <option value="{{ $icon[0] }}">
                                    {{ $icon[1] }}
                                </option>

                            @endforeach
                        </select>

                        <!-- PREVIEW -->
                        <div class="mt-3 flex items-center gap-3">
                            <div id="iconPreview"
                                class="w-12 h-12 flex items-center justify-center rounded-xl bg-sky-50 text-2xl">
                                
                            </div>

                            <p class="text-sm text-gray-500">
                                Selected icon preview
                            </p>
                        </div>
                    </div>

                    <!-- FEATURES (NEW) -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Features
                        </label>

                        <div id="features-wrapper">

                            <div class="flex gap-2 mb-2 feature-item">
                                <input type="text"
                                    name="features[]"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500"
                                    placeholder="Enter feature">

                                <button type="button"
                                        onclick="removeFeature(this)"
                                        class="px-3 py-2 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600">
                                    ✕
                                </button>
                            </div>

                        </div>

                        <button type="button"
                                onclick="addFeature()"
                                class="text-sm text-sky-600 hover:underline mt-2">
                            + Add More Feature
                        </button>

                        <p class="text-xs text-gray-400 mt-2">
                            Add multiple features for this service
                        </p>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center pt-4 border-t">

                        <a href="{{ route('admin.other-services.index') }}"
                           class="text-gray-600 hover:text-black text-sm underline">
                            Cancel
                        </a>

                        <button type="submit"
                                class="bg-sky-500 text-white px-6 py-2 rounded-lg text-sm hover:bg-sky-600 transition">
                            Save Service
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- JS for dynamic features -->
    <script>
        function addFeature() {
            let wrapper = document.getElementById('features-wrapper');

            let div = document.createElement('div');
            div.className = "flex gap-2 mb-2 feature-item";

            div.innerHTML = `
                <input type="text"
                    name="features[]"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500"
                    placeholder="Enter feature">

                <button type="button"
                    onclick="removeFeature(this)"
                    class="px-3 py-2 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600">
                    ✕
                </button>
            `;

            wrapper.appendChild(div);
        }

        function removeFeature(btn) {
            btn.parentElement.remove();
        }
    </script>
    <script>
        const iconMap = {
            FaHome: "🏠",
            FaBuilding: "🏢",
            FaChartLine: "📈",
            FaCogs: "⚙️",
            FaLightbulb: "💡",
            FaFileAlt: "📄",
            FaHandshake: "🤝",
            FaDraftingCompass: "📐",
            FaPercentage: "💰",
        };

        document.getElementById("iconSelect").addEventListener("change", function () {
            const value = this.value;
            document.getElementById("iconPreview").innerHTML = iconMap[value] || "❓";
        });
    </script>

</x-app-layout>