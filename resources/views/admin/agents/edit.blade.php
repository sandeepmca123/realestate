<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto mt-10">

            <div class="bg-white rounded-2xl shadow-lg border p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Edit Agent
                    </h2>

                    <a href="{{ route('admin.agents.index') }}"
                       class="text-sm text-gray-600 hover:text-black underline">
                        Back
                    </a>
                </div>

                <form method="POST" id="agentForm" action="{{ route('admin.agents.update', $agent->id) }}"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <!-- GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- NAME -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Full Name
                            </label>
                            <input type="text" name="name" value="{{ old('name', $agent->name) }}"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black" required>
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_name"></p>
                        </div>

                        <!-- EMAIL -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Email Address
                            </label>
                            <input type="email" name="email" value="{{ old('email', $agent->email) }}"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black" required>
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_email"></p>    
                        </div>

                        <!-- PASSWORD -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Password
                            </label>
                            <input type="password" name="password" placeholder="Leave blank to keep current password"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_password"></p>
                        </div>

                        <!-- PHONE -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Phone Number
                            </label>
                            <input type="text" name="phone" value="{{ old('phone', $agent->phone) }}"
                                class="w-full border border-gray-300 p-3 rounded-lg mt-1 focus:ring-2 focus:ring-black">
                            <p class="text-red-500 text-sm mt-1 hidden" id="error_phone"></p>
                        </div>

                        <!-- IMAGE -->
                        <div class="md:col-span-2">
                            <label class="text-sm font-semibold text-gray-700">
                                Profile Image
                            </label>

                            <div class="flex items-center gap-4 mt-2">

                                <!-- Current Image -->
                                @if($agent->img)
                                    <img src="{{ asset('public/'.$agent->img) }}"
                                         class="w-16 h-16 rounded-full object-cover border">
                                @endif

                                <!-- Upload -->
                                <input type="file" name="img" class="w-full border border-gray-300 p-3 rounded-lg bg-gray-50">
                                <p class="text-red-500 text-sm mt-1 hidden" id="error_img"></p>
                            </div>
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="flex justify-end gap-3 mt-8">
                        <a href="{{ route('admin.agents.index') }}" class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                            Cancel
                        </a>

                        <button class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 transition">
                            Update Agent
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
<script>
    document.getElementById("agentForm").addEventListener("submit", function(e) {

        let isValid = true;

        // INPUTS
        const name = document.querySelector("[name='name']");
        const email = document.querySelector("[name='email']");
        const password = document.querySelector("[name='password']");
        const phone = document.querySelector("[name='phone']");
        const img = document.querySelector("[name='img']");

        // RESET
        document.querySelectorAll("input").forEach(el => {
            el.classList.remove("border-red-500");
        });

        document.querySelectorAll("[id^='error_']").forEach(el => {
            el.innerText = "";
            el.classList.add("hidden");
        });

        // HELPERS
        function showError(id, message, input = null) {

            const error = document.getElementById(id);

            if (error) {
                error.innerText = message;
                error.classList.remove("hidden");
            }

            if (input) {
                input.classList.add("border-red-500");
            }

            isValid = false;
        }

        // NAME
        if (!name.value.trim()) {

            showError(
                "error_name",
                "Full name is required",
                name
            );

        } else if (name.value.trim().length < 3) {

            showError(
                "error_name",
                "Minimum 3 characters required",
                name
            );
        }

        // EMAIL
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!email.value.trim()) {

            showError(
                "error_email",
                "Email is required",
                email
            );

        } else if (!emailPattern.test(email.value.trim())) {

            showError(
                "error_email",
                "Enter valid email address",
                email
            );
        }

        // PASSWORD
        if (!password.value.trim()) {

            showError(
                "error_password",
                "Password is required",
                password
            );

        } else if (password.value.length < 6) {

            showError(
                "error_password",
                "Password must be at least 6 characters",
                password
            );
        }

        // PHONE
        const phonePattern = /^[0-9]{10,15}$/;

        if (!phone.value.trim()) {

            showError(
                "error_phone",
                "Phone number is required",
                phone
            );

        } else if (!phonePattern.test(phone.value.trim())) {

            showError(
                "error_phone",
                "Enter valid phone number",
                phone
            );
        }

        // IMAGE
        if (img.files.length > 0) {

            const file = img.files[0];

            const allowed = [
                "image/jpeg",
                "image/png",
                "image/jpg",
                "image/webp"
            ];

            if (!allowed.includes(file.type)) {

                showError(
                    "error_img",
                    "Only JPG, PNG & WEBP images allowed",
                    img
                );
            }

            if (file.size > 5 * 1024 * 1024) {

                showError(
                    "error_img",
                    "Image size must be less than 5MB",
                    img
                );
            }
        }

        // STOP SUBMIT
        if (!isValid) {

            e.preventDefault();

            const firstError = document.querySelector(".border-red-500");

            if (firstError) {

                firstError.scrollIntoView({
                    behavior: "smooth",
                    block: "center"
                });
            }
        }

    });
</script>