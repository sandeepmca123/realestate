<!-- Without sataus code  -->

<!-- <div class="p-6 max-w-lg mx-auto bg-white shadow-sm rounded-xl border border-gray-200 mt-10">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-4">Add Space Use</h2>

        <form action="{{ route('admin.space-uses.store') }}" 
              method="POST" 
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Name</label>
                <input type="text" name="name"
                       placeholder="e.g. Office, Retail, Studio"
                       class="w-full border-gray-300 rounded-lg shadow-sm p-2.5"
                       required>
            </div>

            <div>
                <label class="block font-medium">Icon</label>
                <input type="file" name="icon"
                       class="w-full border p-2 rounded"
                       accept="image/*">
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Property Type</label>
                <select name="property_type_id"
                        class="w-full border-gray-300 rounded-lg shadow-sm p-2.5"
                        required>

                    <option value="">Select Property Status</option>

                    @foreach($propertyTypes as $type)
                        <option value="{{ $type->id }}">
                            {{ $type->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="pt-4 flex items-center justify-between">
                <a href="{{ route('admin.space-uses.index') }}"
                   class="text-gray-600 hover:text-gray-800 font-medium">
                   Cancel
                </a>

                <button type="submit"
                        class="px-6 py-2.5 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition shadow-md">
                    Save Space Use
                </button>
            </div>

        </form>
    </div> -->


<x-app-layout>
    <div class="p-6 max-w-lg mx-auto bg-white shadow-sm rounded-xl border border-gray-200 mt-10">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-4">Add Space Use</h2>

        <form action="{{ route('admin.space-uses.store') }}" 
              method="POST" 
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Name</label>
                <input type="text" name="name"
                       placeholder="e.g. Office, Retail, Studio"
                       class="w-full border-gray-300 rounded-lg shadow-sm p-2.5"
                       required>
            </div>

            <div>
                <label class="block font-medium text-gray-700 mb-1">Icon</label>
                <input type="file" name="icon"
                       class="w-full border p-2 rounded-lg"
                       accept="image/*">
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Property Type </label>
                <select name="property_type_id" id="property_type"
                        class="w-full border-gray-300 rounded-lg shadow-sm p-2.5"
                        required>
                    <option value="">Select Type</option>
                    @foreach($propertyTypes as $type)
                        <option value="{{ $type->id }}">
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Property Status (Category)</label>
                <select name="property_status_id" id="property_status"
                        class="w-full border-gray-300 rounded-lg shadow-sm p-2.5 bg-gray-50"
                        >
                    <option value="">Select Property Type First</option>
                </select>
            </div>

            <div class="pt-4 flex items-center justify-between">
                <a href="{{ route('admin.space-uses.index') }}"
                   class="text-gray-600 hover:text-gray-800 font-medium underline">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-2.5 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition shadow-md">
                    Save Space Use
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('property_type').addEventListener('change', function() {
            const typeId = this.value;
            const statusSelect = document.getElementById('property_status');

           
            statusSelect.innerHTML = '<option value="">Loading...</option>';
            statusSelect.disabled = true;
            statusSelect.classList.add('bg-gray-50');

            if (!typeId) {
                statusSelect.innerHTML = '<option value="">Select Property Type First</option>';
                return;
            }

            fetch(`/admin/get-statuses-by-typee?property_type_id=${typeId}`)
                .then(response => response.json())
                .then(data => {
                    console.log("Data received:", data);
                    statusSelect.innerHTML = '<option value="">Select Property Status</option>';
                    
                    if (data.length > 0) {
                        data.forEach(status => {
                           
                            const id = status._id || status.id; 
                            statusSelect.innerHTML += `<option value="${id}">${status.name}</option>`;
                        });
                        statusSelect.disabled = false;
                        statusSelect.classList.remove('bg-gray-50');
                    } else {
                        statusSelect.innerHTML = '<option value="">No Status Found</option>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    statusSelect.innerHTML = '<option value="">Error loading data</option>';
                });
        });
    </script>
</x-app-layout>



 