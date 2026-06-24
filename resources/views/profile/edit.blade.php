<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">
                Profile Settings
            </h2>

            <span class="text-sm text-gray-500">
                Manage your account information
            </span>
        </div>
    </x-slot>

    

    <div class="py-10 bg-gray-50 min-h-screen">

        <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT SIDEBAR CARD -->
            <div class="bg-white rounded-2xl shadow-sm border p-6 h-fit">

                <div class="flex flex-col items-center text-center">

                    <div class="relative group w-24 h-24">

                        <form id="avatarForm" method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="w-24 h-24 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center text-2xl font-bold text-gray-600 border">
                                @if(auth()->user()->img)
                                    <img src="{{ asset(auth()->user()->img) }}"
                                        class="w-full h-full object-cover"
                                        id="avatarPreview">
                                @else
                                    <span id="avatarInitial">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                    <img class="hidden w-full h-full object-cover" id="avatarPreview">
                                @endif
                            </div>

                            <input type="file" id="avatarInput" name="avatar" accept="image/*" class="hidden">
                        </form>

                        <label for="avatarInput" class="absolute bottom-0 right-0 translate-x-1 translate-y-1 w-7 h-7 flex items-center
                                justify-center bg-black text-white text-xs rounded-full shadow-md cursor-pointer opacity-0 group-hover:opacity-100
                                transition-all duration-200 hover:scale-110"> ✎
                        </label>
                    </div>

                    <input type="file" name="avatar" id="avatarInput" class="hidden" accept="image/*">

                    <h3 class="mt-4 text-lg font-semibold text-gray-900">
                        {{ auth()->user()->name }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ auth()->user()->email }}
                    </p>

                    <div class="mt-4 text-xs bg-blue-50 text-blue-600 px-3 py-1 rounded-full">
                        Active Account
                    </div>
                </div>

                <div class="mt-6 border-t pt-4 text-sm text-gray-500 space-y-2">
                    <p>📅 Joined recently</p>
                    <p>🔐 Secure account</p>
                </div>
            </div>

            <!-- RIGHT CONTENT -->
            <div class="lg:col-span-2 space-y-6">

                <!-- PROFILE INFO -->
                <div class="bg-white rounded-2xl shadow-sm border p-6">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <!-- PASSWORD -->
                <div class="bg-white rounded-2xl shadow-sm border p-6">

                    @include('profile.partials.update-password-form')
                </div>

                <!-- DELETE ACCOUNT -->
                <div class="bg-white rounded-2xl shadow-sm border p-6 border-red-100">

                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-lg font-semibold text-red-600">
                            Danger Zone
                        </h2>
                    </div>

                    <div class="p-4 bg-red-50 rounded-xl border border-red-100">
                        @include('profile.partials.delete-user-form')
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const input = document.getElementById("avatarInput");
        const form = document.getElementById("avatarForm");
        const preview = document.getElementById("avatarPreview");
        const initial = document.getElementById("avatarInitial");

        input?.addEventListener("change", function () {

            const file = this.files[0];
            if (!file) return;

            // preview
            const reader = new FileReader();
            reader.onload = function (e) {

                if (preview) {
                    preview.src = e.target.result;
                    preview.classList.remove("hidden");
                }

                if (initial) {
                    initial.style.display = "none";
                }
            };
            reader.readAsDataURL(file);

            // AUTO SUBMIT (instant save)
            const formData = new FormData(form);

            fetch(form.action, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                console.log("Uploaded", data);
            })
            .catch(err => console.error(err));
        });
    });
</script>