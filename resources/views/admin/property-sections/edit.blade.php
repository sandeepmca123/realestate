<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto">

            <h2 class="text-3xl font-bold mb-6 text-gray-800">
                Edit Property Section
            </h2>

            <div class="bg-white shadow-lg rounded-lg p-6 border border-gray-200">

                <form id="propertySectionEditForm"
                      action="{{ route('admin.property-sections.update', $PropertySection->_id) }}"
                      method="POST"
                      class="space-y-6">

                    @csrf
                    @method('PUT')

                    <!-- NAME -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Name
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ $PropertySection->name }}"
                               placeholder="Property Section Name"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">

                        <p id="nameError"
                           class="text-red-500 text-sm mt-1 hidden"></p>

                    </div>

                    <!-- DESCRIPTION -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Description
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  placeholder="Optional description"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">{{ $PropertySection->description }}</textarea>

                        <p id="descriptionError"
                           class="text-red-500 text-sm mt-1 hidden"></p>

                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-end gap-3">

                        <a href="{{ route('admin.property-sections.index') }}"
                           class="px-6 py-2 bg-gray-300 text-gray-800 font-semibold rounded-lg hover:bg-gray-400 transition shadow-md">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition shadow-md">
                            Update Section
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- VALIDATION -->
    <script>

        document.getElementById("propertySectionEditForm").addEventListener("submit", function(e) {

            let isValid = true;

            // INPUTS
            const name = document.getElementById("name");
            const description = document.getElementById("description");

            // ERRORS
            const nameError = document.getElementById("nameError");
            const descriptionError = document.getElementById("descriptionError");

            // RESET
            [name, description].forEach(el => {
                el.classList.remove("border-red-500");
            });

            [nameError, descriptionError].forEach(el => {
                el.classList.add("hidden");
                el.innerText = "";
            });

            // NAME VALIDATION
            if(name.value.trim() === "") {

                isValid = false;

                name.classList.add("border-red-500");

                nameError.innerText = "Section name is required";
                nameError.classList.remove("hidden");
            }

            // DESCRIPTION VALIDATION
            if(description.value.trim() === "") {

                isValid = false;

                description.classList.add("border-red-500");

                descriptionError.innerText = "Description is required";
                descriptionError.classList.remove("hidden");
            }

            // STOP FORM SUBMIT
            if(!isValid) {
                e.preventDefault();
            }

        });

    </script>

</x-app-layout>