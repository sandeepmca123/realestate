<section class="max-w-3xl mx-auto">

    <!-- TITLE -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            {{ __("Update your profile details and email address.") }}
        </p>
    </div>

    <!-- FORM WRAPPER (NO BOX HEAVY LOOK) -->
    <form method="post" action="{{ route('profile.update') }}" class="space-y-7">

        @csrf
        @method('patch')

        <!-- NAME -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" />

            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-2 block w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200
                       focus:bg-white focus:border-black focus:ring-0 transition"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- EMAIL -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-2 block w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200
                       focus:bg-white focus:border-black focus:ring-0 transition"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            <!-- EMAIL WARNING -->
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 text-sm text-yellow-700 bg-yellow-50 px-4 py-3 rounded-xl">

                    {{ __('Your email is not verified.') }}

                    <button
                        form="send-verification"
                        class="ml-2 underline font-medium text-black hover:text-gray-700"
                    >
                        {{ __('Resend link') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-green-600 font-medium">
                            {{ __('Verification link sent!') }}
                        </p>
                    @endif

                </div>
            @endif
        </div>

        <!-- SAVE BUTTON -->
        <div class="flex items-center justify-between pt-2">

            <x-primary-button
                class="px-6 py-3 rounded-xl bg-black hover:bg-gray-800 transition shadow-sm"
            >
                {{ __('Save Changes') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-medium"
                >
                    {{ __('Saved successfully.') }}
                </p>
            @endif

        </div>

    </form>
</section>