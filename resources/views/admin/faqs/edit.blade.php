<x-app-layout>
<div class="p-6 bg-gray-100 min-h-screen">
    <div class="max-w-3xl mx-auto mt-10">

        <div class="bg-white rounded-2xl shadow border p-6">

            <!-- Header -->
            <div class="border-b pb-4 mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Edit FAQ
                </h1>
            </div>

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="mb-5 p-4 bg-red-100 border border-red-300 text-red-700 rounded text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('admin.faqs.update', $faq->_id) }}"
                  method="POST"
                  class="space-y-5">

                @csrf
                @method('PUT')

                <!-- Question -->
                <div>
                    <label class="text-sm font-semibold text-gray-700">Question</label>
                    <input type="text"
                           name="question"
                           value="{{ $faq->question }}"
                           class="w-full border p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black focus:outline-none"
                           required>
                </div>

                <!-- Answer -->
                <div>
                    <label class="text-sm font-semibold text-gray-700">Answer</label>
                    <textarea name="answer"
                              rows="5"
                              class="w-full border p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black focus:outline-none"
                              required>{{ $faq->answer }}</textarea>
                </div>

                <!-- Status -->
                <div>
                    <label class="text-sm font-semibold text-gray-700">Status</label>
                    <select name="status"
                            class="w-full border p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black focus:outline-none">

                        <option value="1" {{ $faq->status ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ !$faq->status ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex justify-between items-center pt-4 border-t">

                    <a href="{{ route('admin.faqs.index') }}"
                       class="text-gray-600 underline text-sm">
                        Cancel
                    </a>

                    <button type="submit"
                            class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 transition">
                        Update FAQ
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
</x-app-layout>