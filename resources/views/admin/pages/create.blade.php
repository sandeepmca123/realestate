<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-100 via-white to-gray-200 py-10 px-4">

        <div class="max-w-6xl mx-auto">

            <!-- PAGE HEADER -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

                <div>
                    <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">
                        Create CMS Page
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Manage content, SEO settings and visibility for your website pages.
                    </p>
                </div>

                <a href="{{ route('admin.pages.index') }}"
                   class="inline-flex items-center gap-2 bg-white border border-gray-300 px-5 py-3 rounded-2xl shadow-sm hover:shadow-md transition text-sm font-semibold text-gray-700">
                    ← Back to Pages
                </a>

            </div>

            <!-- ERROR MESSAGE -->
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 shadow-sm">

                    <div class="flex items-start gap-3">

                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 text-lg font-bold">
                            !
                        </div>

                        <div>
                            <h3 class="font-bold text-red-700 mb-2">
                                Validation Errors
                            </h3>

                            <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>

                    </div>

                </div>
            @endif

            <!-- MAIN CARD -->
            <div class="bg-white rounded-[30px] overflow-hidden shadow-2xl border border-gray-200">

                <!-- TOP SECTION -->
                <div class="bg-black px-8 py-7">

                    <div class="flex items-center justify-between">

                        <div>
                            <h2 class="text-2xl font-bold text-white">
                                New Page Information
                            </h2>

                            <p class="text-gray-300 text-sm mt-1">
                                Fill all details carefully before publishing.
                            </p>
                        </div>

                        <div class="hidden md:flex items-center justify-center w-14 h-14 rounded-2xl bg-white/10 text-white text-2xl">
                            📄
                        </div>

                    </div>

                </div>

                <!-- FORM -->
                <form action="{{ route('admin.pages.store') }}" method="POST">

                    @csrf

                    <div class="p-8 lg:p-10 space-y-10">

                        <!-- BASIC DETAILS -->
                        <div>

                            <div class="flex items-center gap-3 mb-6">

                                <div class="w-10 h-10 rounded-xl bg-black text-white flex items-center justify-center font-bold">
                                    1
                                </div>

                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">
                                        Basic Details
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Main information about your page
                                    </p>
                                </div>

                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <!-- TITLE -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Page Title
                                    </label>

                                    <input type="text"
                                           name="title"
                                           value="{{ old('title') }}"
                                           placeholder="Enter page title"
                                           class="w-full rounded-2xl border border-gray-300 px-5 py-4 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:outline-none transition">
                                </div>

                                <!-- SLUG -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        URL Slug
                                    </label>

                                    <input type="text"
                                           name="slug"
                                           value="{{ old('slug') }}"
                                           placeholder="example-page"
                                           class="w-full rounded-2xl border border-gray-300 px-5 py-4 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:outline-none transition">
                                </div>

                            </div>

                        </div>

                        <!-- CONTENT -->
                        <div>

                            <div class="flex items-center gap-3 mb-6">

                                <div class="w-10 h-10 rounded-xl bg-black text-white flex items-center justify-center font-bold">
                                    2
                                </div>

                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">
                                        Page Content
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Add complete content for your page
                                    </p>
                                </div>

                            </div>

                            <textarea name="content"
                                      rows="10"
                                      placeholder="Write detailed content here..."
                                      class="w-full rounded-3xl border border-gray-300 px-5 py-5 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:outline-none transition">{{ old('content') }}</textarea>

                        </div>

                        <!-- SEO -->
                        <div>

                            <div class="flex items-center gap-3 mb-6">

                                <div class="w-10 h-10 rounded-xl bg-black text-white flex items-center justify-center font-bold">
                                    3
                                </div>

                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">
                                        SEO Optimization
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Improve visibility in search engines
                                    </p>
                                </div>

                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <!-- META TITLE -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Meta Title
                                    </label>

                                    <input type="text"
                                           name="meta_title"
                                           value="{{ old('meta_title') }}"
                                           placeholder="SEO title"
                                           class="w-full rounded-2xl border border-gray-300 px-5 py-4 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:outline-none transition">
                                </div>

                                <!-- KEYWORDS -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Meta Keywords
                                    </label>

                                    <input type="text"
                                           name="meta_keywords"
                                           value="{{ old('meta_keywords') }}"
                                           placeholder="keyword1, keyword2"
                                           class="w-full rounded-2xl border border-gray-300 px-5 py-4 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:outline-none transition">
                                </div>

                            </div>

                            <!-- META DESCRIPTION -->
                            <div class="mt-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Meta Description
                                </label>

                                <textarea name="meta_description"
                                          rows="4"
                                          placeholder="Short SEO description..."
                                          class="w-full rounded-3xl border border-gray-300 px-5 py-5 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:outline-none transition">{{ old('meta_description') }}</textarea>
                            </div>

                        </div>

                        <!-- SETTINGS -->
                        <div>

                            <div class="flex items-center gap-3 mb-6">

                                <div class="w-10 h-10 rounded-xl bg-black text-white flex items-center justify-center font-bold">
                                    4
                                </div>

                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">
                                        Page Settings
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Control indexing and status
                                    </p>
                                </div>

                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <!-- ROBOTS -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Robots
                                    </label>

                                    <select name="robots"
                                            class="w-full rounded-2xl border border-gray-300 px-5 py-4 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:outline-none transition">

                                        <option value="index, follow">Index, Follow</option>
                                        <option value="noindex, follow">No Index, Follow</option>
                                        <option value="index, nofollow">Index, No Follow</option>
                                        <option value="noindex, nofollow">No Index, No Follow</option>

                                    </select>
                                </div>

                                <!-- STATUS -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Status
                                    </label>

                                    <select name="status"
                                            class="w-full rounded-2xl border border-gray-300 px-5 py-4 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:outline-none transition">

                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>

                                    </select>
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- FOOTER -->
                    <div class="bg-gray-50 border-t border-gray-200 px-8 py-6 flex items-center justify-end gap-4">

                        <a href="{{ route('admin.pages.index') }}"
                           class="px-6 py-3 rounded-2xl border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 transition font-medium">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-8 py-3 rounded-2xl bg-black text-white hover:bg-gray-800 transition font-semibold shadow-lg">
                            Create Page
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>