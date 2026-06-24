<x-app-layout>
<div class="p-6 bg-gray-100 min-h-screen">
    <div class="max-w-3xl mx-auto mt-10">

        <div class="bg-white rounded-2xl shadow border p-6">

            <!-- Header -->
            <div class="flex justify-between items-center border-b pb-4 mb-6">
                <h1 class="text-2xl font-bold text-gray-800">FAQs</h1>

                <a href="{{ route('admin.faqs.create') }}"
                   class="bg-black text-white px-5 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
                    + Add FAQ
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-700 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- FAQ List -->
            <div class="space-y-3">

                @forelse($faqs as $faq)
                <div x-data="{ open: false }"
                     class="border rounded-xl overflow-hidden bg-white shadow-sm">

                    <!-- Question -->
                    <button @click="open = !open"
                            class="w-full flex justify-between items-center px-5 py-4 bg-gray-50 hover:bg-gray-100 transition">

                        <span class="font-semibold text-gray-800 text-left">
                            {{ $faq->question }}
                        </span>

                        <svg :class="{'rotate-180': open}"
                             class="w-5 h-5 text-gray-600 transition-transform"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M19 9l-7 7-7-7" />
                        </svg>

                    </button>

                    <!-- Answer -->
                    <div x-show="open" x-transition
                         class="px-5 py-4 border-t text-sm text-gray-700 bg-white">

                        <div class="mb-4 leading-relaxed">
                            {!! $faq->answer !!}
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-end gap-2">

                            <a href="{{ route('admin.faqs.edit', $faq->_id) }}"
                               class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="{{ route('admin.faqs.destroy', $faq->_id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </div>

                    </div>
                </div>

                @empty
                <div class="text-center text-gray-500 py-10">
                    No FAQs found
                </div>
                @endforelse

            </div>

        </div>
    </div>
</div>

<!-- Alpine JS -->
<script src="//unpkg.com/alpinejs" defer></script>
</x-app-layout>