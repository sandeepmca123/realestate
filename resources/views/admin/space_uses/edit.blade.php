<!-- Without sataus code  -->

    <!-- <div class="p-6 max-w-lg mx-auto bg-white shadow-sm rounded-xl border border-gray-200 mt-10">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-4">Edit Space Use</h2>
        <form action="{{ route('admin.space-uses.update', $spaceUse->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $spaceUse->name) }}" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm p-2.5" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Icon (Image File)</label>
                
                @if($spaceUse->icon)
                    <div class="mb-3 flex items-center space-x-3">
                        <img src="{{ asset('storage/' . $spaceUse->icon) }}" alt="Current Icon" class="w-12 h-12 object-cover rounded border">
                        <span class="text-xs text-gray-500">Current Icon</span>
                    </div>
                @endif

                <input type="file" name="icon" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm p-2" accept="image/*">
                <p class="text-xs text-gray-500 mt-1">Leave blank to keep the current image.</p>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Property Type</label>
                <select name="property_type_id" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm p-2.5" required>
                    <option value="">Select Property Status</option>
                    @foreach($propertyTypes as $type)
                        <option value="{{ $type->id }}" {{ $spaceUse->property_type_id == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pt-4 flex items-center justify-between">
                <a href="{{ route('admin.space-uses.index') }}" class="text-gray-600 hover:text-gray-800 font-medium">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition shadow-md">
                    Update Space Use
                </button>
            </div>
        </form>
    </div> -->

    <x-app-layout>
    <div class="p-6 max-w-lg mx-auto bg-white shadow-sm rounded-xl border border-gray-200 mt-10">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-4">Edit Space Use</h2>
        
        <form action="{{ route('admin.space-uses.update', $spaceUse->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $spaceUse->name) }}" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm p-2.5" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Icon (Image File)</label>
                @if($spaceUse->icon)
                    <div class="mb-3 flex items-center space-x-3">
                        <img src="{{ asset('storage/' . $spaceUse->icon) }}" alt="Current Icon" class="w-12 h-12 object-cover rounded border">
                        <span class="text-xs text-gray-500">Current Icon</span>
                    </div>
                @endif
                <input type="file" name="icon" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm p-2" accept="image/*">
                <p class="text-xs text-gray-500 mt-1">Leave blank to keep the current image.</p>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Property Type</label>
                <select name="property_type_id" id="property_type" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm p-2.5" required>
                    <option value="">Select Property Type</option>
                    @foreach($propertyTypes as $type)
                        <option value="{{ $type->id }}" {{ $spaceUse->property_type_id == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Property Status</label>
                <select name="property_status_id" id="property_status" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm p-2.5" >
                    <option value="">Select Status</option>
                    </select>
            </div>

            <div class="pt-4 flex items-center justify-between">
                <a href="{{ route('admin.space-uses.index') }}" class="text-gray-600 hover:text-gray-800 font-medium">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition shadow-md">
                    Update Space Use
                </button>
            </div>
        </form>
    </div>

    <script>
       
        const selectedStatusId = "{{ $spaceUse->property_status_id ?? '' }}";

        function fetchStatuses(typeId, initialLoad = false) {
            const statusSelect = document.getElementById('property_status');
            
            if (!typeId) {
                statusSelect.innerHTML = '<option value="">Select Property Type First</option>';
                return;
            }

            statusSelect.innerHTML = '<option value="">Loading...</option>';

            fetch(`/admin/get-statuses-by-typee?property_type_id=${typeId}`)
                .then(response => response.json())
                .then(data => {
                    statusSelect.innerHTML = '<option value="">Select Property Status</option>';
                    data.forEach(status => {
                        const id = status._id || status.id;
                      
                        const isSelected = (initialLoad && id === selectedStatusId) ? 'selected' : '';
                        statusSelect.innerHTML += `<option value="${id}" ${isSelected}>${status.name}</option>`;
                    });
                })
                .catch(error => console.error('Error:', error));
        }

        
        document.getElementById('property_type').addEventListener('change', function() {
            fetchStatuses(this.value);
        });

       
        document.addEventListener('DOMContentLoaded', function() {
            const initialTypeId = document.getElementById('property_type').value;
            if (initialTypeId) {
                fetchStatuses(initialTypeId, true);
            }
        });
    </script>
</x-app-layout>