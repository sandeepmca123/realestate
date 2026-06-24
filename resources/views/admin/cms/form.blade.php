<x-app-layout>
<div class="p-6 bg-gray-100 min-h-screen">

    <div class="max-w-4xl mx-auto mt-10">

        <div class="bg-white rounded-2xl shadow-lg border p-6">

            <!-- HEADER -->
            <div class="flex justify-between items-center mb-6 border-b pb-4">

                <h2 class="text-2xl font-bold text-gray-800">
                    {{ isset($content) ? 'Edit' : 'Add' }} {{ ucfirst(str_replace('_', ' ', $type)) }}
                </h2>

                <a href="{{ route('admin.cms.index', $type) }}"
                   class="bg-gray-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-gray-700">
                    Back
                </a>

            </div>

            <form 
                action="{{ isset($content) 
                    ? route('admin.cms.update', ['type' => $type, 'id' => $content->_id]) 
                    : route('admin.cms.store', ['type' => $type]) }}" 
                method="POST" 
                enctype="multipart/form-data">

                @csrf
                @if(isset($content))
                    @method('PUT')
                @endif

                <!-- GRID -->
                <div class="grid grid-cols-1 gap-6">

                    <!-- TITLE -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Title</label>
                        <input type="text" name="title"
                               value="{{ $content->title ?? old('title') }}"
                               class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200"
                               required>
                    </div>

                    <!-- CONTENT -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Content</label>
                        <textarea id="editor" name="content"
                                  class="w-full border rounded-lg p-2 mt-1 min-h-[150px] editor">
                            {{ $content->content ?? old('content') }}
                        </textarea>
                    </div>

                    <!-- IMAGE -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Image</label>
                        <input type="file" name="image"
                               class="w-full border rounded-lg p-2 mt-1">

                        @if(isset($content) && $content->image)
                            <div class="mt-3">
                                <img src="{{ asset($content->image) }}"
                                     class="w-40 h-24 object-cover rounded-lg border">
                            </div>
                        @endif
                    </div>

                    <!-- STATUS -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Status</label>
                        <select name="status"
                                class="w-full border rounded-lg p-2 mt-1">
                            <option value="1" {{ (isset($content) && $content->status) ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ (isset($content) && !$content->status) ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="mt-8 flex justify-end">

                    <button type="submit"
                            class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">

                        {{ isset($content) ? 'Update' : 'Create' }}

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
</x-app-layout>