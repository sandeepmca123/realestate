<x-app-layout>
    <div class="max-w-2xl mx-auto mt-12">

        <div class="bg-white rounded-2xl shadow-lg border p-8">

            <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-3">
                Edit Category / Sub-Category
            </h2>

            <form id="editCategoryForm"
                  method="POST"
                  action="{{ route('admin.property_category.update', $category->_id) }}">

                @csrf
                @method('PUT')

                <!-- Sections -->
                <div class="mb-6">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Select Property Sections
                    </label>

                    <div class="grid grid-cols-2 gap-3">

                        @foreach($sections as $section)

                            <label class="flex items-center gap-2 border p-2 rounded-lg cursor-pointer hover:bg-gray-50">

                                <input type="checkbox"
                                       name="section_ids[]"
                                       value="{{ $section->_id }}"
                                       class="accent-black section-checkbox"

                                       {{ in_array($section->_id, $category->sections->pluck('_id')->toArray()) ? 'checked' : '' }}>

                                <span>{{ $section->name }}</span>

                            </label>

                        @endforeach

                    </div>

                    <p id="sectionError"
                       class="text-red-500 text-sm mt-2 hidden"></p>

                </div>

                <!-- Parent Category -->
                <div class="mb-6">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Parent Category
                    </label>

                    <select name="parent_id"
                            id="parent_id"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black">

                        <option value="">-- Main Category --</option>

                        @foreach($parentCategories as $parent)

                            <option value="{{ $parent->_id }}"
                                {{ $category->parent_id == $parent->_id ? 'selected' : '' }}>

                                {{ $parent->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Name -->
                <div class="mb-8">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Category Name
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ $category->name }}"
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black">

                    <p id="nameError"
                       class="text-red-500 text-sm mt-2 hidden"></p>

                </div>

                <!-- Buttons -->
                <div class="flex justify-between items-center">

                    <a href="{{ route('admin.property_category.index') }}"
                       class="text-sm text-gray-600 hover:text-black">
                        ← Cancel
                    </a>

                    <button type="submit"
                            class="bg-black text-white px-6 py-3 rounded-lg hover:bg-gray-800">
                        Update
                    </button>

                </div>

            </form>
        </div>
    </div>

    <!-- VALIDATION -->
    <script>
        document.getElementById("editCategoryForm").addEventListener("submit", function(e) {
            let isValid = true;

            // INPUTS
            const name = document.getElementById("name");
            const sections = document.querySelectorAll(".section-checkbox");

            // ERRORS
            const nameError = document.getElementById("nameError");
            const sectionError = document.getElementById("sectionError");

            // RESET
            name.classList.remove("border-red-500");

            [nameError, sectionError].forEach(el => {
                el.classList.add("hidden");
                el.innerText = "";
            });

            // NAME VALIDATION
            if(name.value.trim() === "") {
                isValid = false;

                name.classList.add("border-red-500");
                nameError.innerText = "Category name is required";
                nameError.classList.remove("hidden");
            }

            // SECTION VALIDATION
            let checked = false;

            sections.forEach(section => {
                if(section.checked) {
                    checked = true;
                }
            });

            if(!checked) {
                isValid = false;

                sectionError.innerText = "Please select at least one property section";
                sectionError.classList.remove("hidden");
            }

            // STOP FORM
            if(!isValid) {
                e.preventDefault();
            }

        });

    </script>

</x-app-layout>