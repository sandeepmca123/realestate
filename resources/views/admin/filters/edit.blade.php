<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">
            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800"> Edit Dynamic Filter </h2>
                    <a href="{{ route('admin.filters.index') }}" class="text-sm text-gray-600 hover:text-black underline">
                        Back
                    </a>
                </div>

                <form id="filterForm" method="POST" action="{{ route('admin.filters.update', $filter->_id) }}">
                    @csrf
                    @method('PUT')

                    <!-- GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- NAME -->
                        <div class="md:col-span-2">
                            <label class="text-sm font-semibold text-gray-700">
                                Filter Name
                            </label>
                            <input type="text" name="name" class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black"
                               value="{{ old('name', $filter->name) }}" placeholder="Enter filter name">
                            <p class="text-red-500 text-xs mt-1 hidden" id="nameError"></p>
                        </div>

                        <!-- SECTION -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Section
                            </label>

                            <select name="section_id" id="section" class="w-full border border-gray-300 p-3 rounded-lg mt-1">
                                @foreach($sections as $section)
                                    <option value="{{ $section->_id }}"
                                        {{ $filter->section_id == $section->_id ? 'selected' : '' }}>
                                        {{ $section->name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-red-500 text-xs mt-1 hidden" id="sectionError"></p>
                        </div>

                        <!-- CATEGORY -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Category
                            </label>

                            <select name="category_id" id="category" class="w-full border border-gray-300 p-3 rounded-lg mt-1">
                                <option value="{{ $filter->category_id }}"> Current Selected </option>
                            </select>
                            <p class="text-red-500 text-xs mt-1 hidden" id="categoryError"></p>
                        </div>

                        <!-- SUB CATEGORY -->
                        <div class="md:col-span-2">
                            <label class="text-sm font-semibold text-gray-700">
                                Sub Category
                            </label>

                            <select name="sub_category_id" id="sub_category" class="w-full border border-gray-300 p-3 rounded-lg mt-1">
                                <option value="{{ $filter->sub_category_id }}"> Current Selected </option>
                            </select>
                        </div>

                        <!-- FIELD TYPE -->
                        <div class="md:col-span-2">
                            <label class="text-sm font-semibold text-gray-700">
                                Field Type
                            </label>

                            <select name="field_type" id="field_type" class="w-full border border-gray-300 p-3 rounded-lg mt-1">
                                <option value="text" {{ $filter->field_type == 'text' ? 'selected' : '' }}>Text</option>
                                <option value="editor" {{ $filter->field_type == 'editor' ? 'selected' : '' }}>Editor</option>
                                <option value="single_select" {{ $filter->field_type == 'single_select' ? 'selected' : '' }}>Single Select</option>
                                <option value="multi_select" {{ $filter->field_type == 'multi_select' ? 'selected' : '' }}>Multi Select</option>
                            </select>
                            <p class="text-red-500 text-xs mt-1 hidden" id="typeError"></p>
                        </div>

                    </div>

                    <!-- OPTIONS -->
                    <div id="options_container" class="mt-6 bg-gray-50 border border-gray-200 rounded-xl p-5
                         {{ in_array($filter->field_type, ['single_select','multi_select']) ? '' : 'hidden' }}">

                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-sm font-bold text-gray-700">
                                Dropdown Options
                            </h3>
                            <button type="button" id="add_option" class="bg-black text-white text-xs px-3 py-1 rounded hover:bg-gray-800">
                                + Add Option
                            </button>
                        </div>

                        <div id="options_list" class="space-y-3">
                            @foreach($filter->options ?? [] as $option)
                                <div class="flex gap-2">
                                    <input type="text" name="filter_options[]" value="{{ $option }}" class="w-full border p-2 rounded text-sm">

                                    <button type="button" class="text-red-500 remove"> × </button>
                                </div>
                            @endforeach
                        </div>

                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-end gap-3 mt-8">
                        <a href="{{ route('admin.filters.index') }}" class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                            Cancel
                        </a>

                        <button class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                            Update Filter
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        const savedSection = "{{ $filter->section_id }}";
        const savedCategory = "{{ $filter->category_id }}";
        const savedSubCategory = "{{ $filter->sub_category_id }}";

        /* =========================
        SECTION → CATEGORY
        ========================= */
        document.getElementById('section').addEventListener('change', function () {

            fetch(`/admin/get-categories?section_id=${this.value}`)
                .then(res => res.json())
                .then(data => {

                    let category = document.getElementById('category');
                    category.innerHTML = `<option value="">Select Category</option>`;

                    data.forEach(item => {
                        let selected = (item.id === savedCategory) ? 'selected' : '';
                        category.innerHTML += `<option value="${item.id}" ${selected}>${item.name}</option>`;
                    });

                    // AUTO LOAD SUBCATEGORY AFTER CATEGORY LOAD
                    if (savedCategory) {
                        loadSubCategories(savedCategory);
                    }
                });
        });


        /* =========================
        CATEGORY → SUBCATEGORY
        ========================= */
        document.getElementById('category').addEventListener('change', function () {
            loadSubCategories(this.value);
        });


        function loadSubCategories(categoryId) {

            fetch(`/admin/get-subcategories?category_id=${categoryId}`)
                .then(res => res.json())
                .then(data => {

                    let sub = document.getElementById('sub_category');
                    sub.innerHTML = `<option value="">Select Sub Category</option>`;

                    data.forEach(item => {
                        let selected = (item.id === savedSubCategory) ? 'selected' : '';
                        sub.innerHTML += `<option value="${item.id}" ${selected}>${item.name}</option>`;
                    });

                });
        }

        document.addEventListener('DOMContentLoaded', function () {

            if (savedSection) {

                // Set section value
                document.getElementById('section').value = savedSection;

                // Trigger category load
                fetch(`/admin/get-categories?section_id=${savedSection}`)
                    .then(res => res.json())
                    .then(data => {

                        let category = document.getElementById('category');
                        category.innerHTML = `<option value="">Select Category</option>`;

                        data.forEach(item => {

                            let selected = (item.id === savedCategory) ? 'selected' : '';

                            category.innerHTML += `<option value="${item.id}" ${selected}>${item.name}</option>`;
                        });

                        // AUTO LOAD SUBCATEGORY
                        if (savedCategory) {
                            loadSubCategories(savedCategory);
                        }
                    });
            }
        });

        /* =========================
        FIELD TYPE OPTIONS
        ========================= */
        document.getElementById('field_type').addEventListener('change', function () {

            let box = document.getElementById('options_container');
            let list = document.getElementById('options_list');

            if (this.value === 'single_select' || this.value === 'multi_select') {
                box.classList.remove('hidden');
                if (list.children.length === 0) addOption();
            } else {
                box.classList.add('hidden');
                list.innerHTML = '';
            }
        });

        function addOption(value = '') {
            let list = document.getElementById('options_list');

            let div = document.createElement('div');
            div.className = "flex gap-2";

            div.innerHTML = `
                <input type="text" name="filter_options[]" value="${value}"
                    class="w-full border p-2 rounded text-sm">
                <button type="button" class="text-red-500 remove">×</button>
            `;

            div.querySelector('.remove').onclick = () => div.remove();

            list.appendChild(div);
        }

        document.getElementById('add_option').addEventListener('click', () => addOption());

    </script>
    <script>
        document.getElementById("filterForm").addEventListener("submit", function (e) {

            let isValid = true;

            const name = document.querySelector('input[name="name"]');
            const section = document.getElementById("section");
            const category = document.getElementById("category");
            const fieldType = document.getElementById("field_type");

            // errors
            const nameError = document.getElementById("nameError");
            const sectionError = document.getElementById("sectionError");
            const categoryError = document.getElementById("categoryError");
            const typeError = document.getElementById("typeError");

            // reset
            function reset(el, err) {
                if (!el || !err) return;
                err.classList.add("hidden");
                el.classList.remove("border-red-500");
            }

            reset(name, nameError);
            reset(section, sectionError);
            reset(category, categoryError);
            reset(fieldType, typeError);

            // NAME
            if (!name.value.trim()) {
                isValid = false;
                nameError.innerText = "Filter name is required";
                nameError.classList.remove("hidden");
                name.classList.add("border-red-500");
            }

            // SECTION
            if (!section.value) {
                isValid = false;
                sectionError.innerText = "Section is required";
                sectionError.classList.remove("hidden");
                section.classList.add("border-red-500");
            }

            // CATEGORY
            if (!category.value) {
                isValid = false;
                categoryError.innerText = "Category is required";
                categoryError.classList.remove("hidden");
                category.classList.add("border-red-500");
            }

            // FIELD TYPE
            if (!fieldType.value) {
                isValid = false;
                typeError.innerText = "Field type is required";
                typeError.classList.remove("hidden");
                fieldType.classList.add("border-red-500");
            }

            // OPTIONS VALIDATION (important)
            const options = document.querySelectorAll('input[name="filter_options[]"]');

            if (
                (fieldType.value === "single_select" || fieldType.value === "multi_select")
                && options.length === 0
            ) {
                isValid = false;
                alert("At least one option required"); // optional
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
</script>
</x-app-layout>