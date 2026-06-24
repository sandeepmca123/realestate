<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto">

            <!-- HEADER -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Edit Page</h1>
                <p class="text-gray-500 mt-1">Update page content and SEO settings</p>
            </div>

            <!-- ERROR BOX -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
                    <ul class="list-disc pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM CARD -->
            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <form action="{{ route('admin.pages.update', $page->_id) }}"
                      method="POST"
                      class="space-y-6">

                    @csrf
                    @method('PUT')

                    <!-- BASIC INFO -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Title</label>
                            <input type="text" name="title"
                                   value="{{ old('title', $page->title) }}"
                                   class="w-full mt-1 border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black">
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Slug</label>
                            <input type="text" name="slug"
                                   value="{{ old('slug', $page->slug) }}"
                                   class="w-full mt-1 border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black">
                        </div>

                    </div>

                    <!-- CONTENT -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Content</label>
                        <textarea name="content" rows="5"
                                  class="w-full mt-1 border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black">{{ old('content', $page->content) }}</textarea>
                    </div>

                    <!-- SEO SECTION -->
                    <div class="border-t pt-5">

                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            SEO Settings
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="text-sm font-semibold text-gray-700">Meta Title</label>
                                <input type="text" name="meta_title"
                                       value="{{ old('meta_title', $page->meta_title) }}"
                                       class="w-full mt-1 border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black">
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-gray-700">Meta Keywords</label>
                                <input type="text" name="meta_keywords"
                                       value="{{ old('meta_keywords', $page->meta_keywords ?? '') }}"
                                       class="w-full mt-1 border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black">
                            </div>

                            <div class="md:col-span-2">
                                <label class="text-sm font-semibold text-gray-700">Meta Description</label>
                                <textarea name="meta_description" rows="3"
                                          class="w-full mt-1 border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black">{{ old('meta_description', $page->meta_description) }}</textarea>
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-gray-700">Robots</label>
                                <select name="robots"
                                        class="w-full mt-1 border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black">

                                    <option value="index, follow" {{ (old('robots', $page->robots ?? '')=='index, follow')?'selected':'' }}>
                                        Index, Follow
                                    </option>

                                    <option value="noindex, follow" {{ (old('robots', $page->robots ?? '')=='noindex, follow')?'selected':'' }}>
                                        No Index, Follow
                                    </option>

                                    <option value="index, nofollow" {{ (old('robots', $page->robots ?? '')=='index, nofollow')?'selected':'' }}>
                                        Index, No Follow
                                    </option>

                                    <option value="noindex, nofollow" {{ (old('robots', $page->robots ?? '')=='noindex, nofollow')?'selected':'' }}>
                                        No Index, No Follow
                                    </option>

                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-gray-700">Status</label>
                                <select name="status"
                                        class="w-full mt-1 border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-black">

                                    <option value="active" {{ $page->status=='active' ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="inactive" {{ $page->status=='inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>
                            </div>

                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t">

                        <a href="{{ route('admin.pages.index') }}"
                           class="px-5 py-2 rounded-xl border text-gray-600 hover:bg-gray-100">
                            Cancel
                        </a>

                        <button type="submit"
                                class="bg-black text-white px-6 py-2 rounded-xl hover:bg-gray-800 transition">
                            Update Page
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</x-app-layout>