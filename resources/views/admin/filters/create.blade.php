<x-app-layout>

<div class="p-6 bg-gray-100 min-h-screen">

    <div class="max-w-7xl mx-auto mt-10">

        <div class="bg-white rounded-2xl shadow-lg border p-6">

            <!-- Header -->
            <div class="flex justify-between items-center mb-6 border-b pb-4">

                <h2 class="text-2xl font-bold text-gray-800">
                    Create Dynamic Filter
                </h2>

                <a href="{{ route('admin.filters.index') }}"
                   class="text-sm text-gray-600 hover:text-black underline">
                    Back
                </a>

            </div>

            <form id="filterForm"
                  method="POST"
                  action="{{ route('admin.filters.store') }}">

                @csrf

                <!-- GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- FILTER NAME -->
                    <div class="md:col-span-2">

                        <label class="text-sm font-semibold text-gray-700">
                            Filter Name
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black focus:outline-none"
                               placeholder="Enter filter name">

                        <p id="nameError"
                           class="text-red-500 text-sm mt-1 hidden"></p>

                    </div>

                    <!-- SECTION -->
                    <div>

                        <label class="text-sm font-semibold text-gray-700">
                            Section
                        </label>

                        <select name="section_id"
                                id="section"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1">

                            <option value="">Select Section</option>

                            @foreach($sections as $section)

                                <option value="{{ $section->_id }}">
                                    {{ $section->name }}
                                </option>

                            @endforeach

                        </select>

                        <p id="sectionError"
                           class="text-red-500 text-sm mt-1 hidden"></p>

                    </div>

                    <!-- CATEGORY -->
                    <div>

                        <label class="text-sm font-semibold text-gray-700">
                            Category
                        </label>

                        <select name="category_id"
                                id="category"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1">

                            <option value="">Select Category</option>

                        </select>

                        <p id="categoryError"
                           class="text-red-500 text-sm mt-1 hidden"></p>

                    </div>

                    <!-- SUB CATEGORY -->
                    <div class="md:col-span-2">

                        <label class="text-sm font-semibold text-gray-700">
                            Sub Category
                        </label>

                        <select name="sub_category_id"
                                id="sub_category"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1">

                            <option value="">Select Sub Category</option>

                        </select>

                        <p id="subCategoryError"
                           class="text-red-500 text-sm mt-1 hidden"></p>

                    </div>

                    <!-- FIELD TYPE -->
                    <div class="md:col-span-2">

                        <label class="text-sm font-semibold text-gray-700">
                            Field Type
                        </label>

                        <select name="field_type"
                                id="field_type"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1">

                            <option value="">Select Type</option>
                            <option value="text">Text</option>
                            <option value="editor">Editor</option>
                            <option value="single_select">Single Select</option>
                            <option value="multi_select">Multi Select</option>

                        </select>

                        <p id="fieldTypeError"
                           class="text-red-500 text-sm mt-1 hidden"></p>

                    </div>

                </div>

                <!-- OPTIONS -->
                <div id="options_container"
                     class="hidden mt-6 bg-gray-50 border border-gray-200 rounded-xl p-5">

                    <div class="flex justify-between items-center mb-4">

                        <h3 class="text-sm font-bold text-gray-700">
                            Dropdown Options
                        </h3>

                        <button type="button"
                                id="add_option"
                                class="bg-black text-white text-xs px-3 py-1 rounded hover:bg-gray-800">

                            + Add Option

                        </button>

                    </div>

                    <div id="options_list" class="space-y-3"></div>

                    <p id="optionError"
                       class="text-red-500 text-sm mt-3 hidden"></p>

                </div>

                <!-- BUTTONS -->
                <div class="flex justify-end gap-3 mt-8">

                    <a href="{{ route('admin.filters.index') }}"
                       class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                        Cancel
                    </a>

                    <button class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                        Save Filter
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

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
                    category.innerHTML += `<option value="${item.id}">${item.name}</option>`;
            });
        });
    });


    /* =========================
    CATEGORY → SUB CATEGORY
    ========================= */
    document.getElementById('category').addEventListener('change', function () {

        fetch(`/admin/get-subcategories?category_id=${this.value}`)
            .then(res => res.json())
            .then(data => {

                let sub = document.getElementById('sub_category');
                sub.innerHTML = `<option value="">Select Sub Category</option>`;

                data.forEach(item => {
                    sub.innerHTML += `<option value="${item.id}">${item.name}</option>`;
            });
        });
    });


    /* =========================
    FIELD TYPE → OPTIONS
    ========================= */
    document.getElementById('field_type').addEventListener('change', function () {

        const box = document.getElementById('options_container');
        const list = document.getElementById('options_list');

        if (this.value === 'single_select' || this.value === 'multi_select') {
            box.classList.remove('hidden');

            if (list.children.length === 0) {
                addOption();
            }
        } else {

            box.classList.add('hidden');
            list.innerHTML = '';
        }
    });


    function addOption() {
        let list = document.getElementById('options_list');
        let div = document.createElement('div');

        div.className = "flex gap-2";

        div.innerHTML = `
            <input type="text" name="filter_options[]" class="option-input w-full border border-gray-300 p-2 rounded text-sm"
                placeholder="Option">

            <button type="button"
                    class="text-red-500 font-bold remove">×</button>
        `;

        div.querySelector('.remove').onclick = () => div.remove();
        list.appendChild(div);
    }
    document.getElementById('add_option').addEventListener('click', addOption);


    /* =========================
    FORM VALIDATION
    ========================= */
    document.getElementById("filterForm").addEventListener("submit", function(e) {
        let isValid = true;

        // INPUTS
        const name = document.getElementById("name");
        const section = document.getElementById("section");
        const category = document.getElementById("category");
        const fieldType = document.getElementById("field_type");
        const optionInputs = document.querySelectorAll(".option-input");

        // ERRORS
        const errors = {
            name: document.getElementById("nameError"),
            section: document.getElementById("sectionError"),
            category: document.getElementById("categoryError"),
            fieldType: document.getElementById("fieldTypeError"),
            option: document.getElementById("optionError"),
        };

        // RESET
        Object.values(errors).forEach(el => {
            el.classList.add("hidden");
            el.innerText = "";
        });

        [name, section, category, fieldType].forEach(el => {
            el.classList.remove("border-red-500");
        });

        // NAME
        if(name.value.trim() === "") {
            isValid = false;

            name.classList.add("border-red-500");
            errors.name.innerText = "Filter name is required";
            errors.name.classList.remove("hidden");
        }

        // SECTION
        if(section.value === "") {
            isValid = false;

            section.classList.add("border-red-500");
            errors.section.innerText = "Section is required";
            errors.section.classList.remove("hidden");
        }

        // CATEGORY
        if(category.value === "") {
            isValid = false;

            category.classList.add("border-red-500");
            errors.category.innerText = "Category is required";
            errors.category.classList.remove("hidden");
        }

        // FIELD TYPE
        if(fieldType.value === "") {
            isValid = false;

            fieldType.classList.add("border-red-500");
            errors.fieldType.innerText = "Field type is required";
            errors.fieldType.classList.remove("hidden");
        }

        // OPTIONS VALIDATION
        if(fieldType.value === "single_select" || fieldType.value === "multi_select") {

            if(optionInputs.length === 0) {
                isValid = false;

                errors.option.innerText = "At least one option is required";
                errors.option.classList.remove("hidden");
            }

            optionInputs.forEach(input => {

                input.classList.remove("border-red-500");

                if(input.value.trim() === "") {
                    isValid = false;

                    input.classList.add("border-red-500");

                    errors.option.innerText = "All options are required";
                    errors.option.classList.remove("hidden");
                }
            });
        }

        // STOP FORM
        if(!isValid) {
            e.preventDefault();
        }
    });

</script>

</x-app-layout>