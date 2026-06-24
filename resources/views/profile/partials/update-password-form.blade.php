<section class="max-w-3xl mx-auto">

    <!-- HEADER -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            {{ __('Use a strong password to keep your account secure.') }}
        </p>
    </div>

    <!-- FORM -->
    <form method="post" action="{{ route('password.update') }}" class="space-y-6">

        @csrf
        @method('put')

        <!-- CURRENT PASSWORD -->
        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />

            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-2 block w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200
                       focus:bg-white focus:border-black focus:ring-0 transition"
                autocomplete="current-password"
            />

            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <!-- NEW PASSWORD -->
        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-2 block w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200
                       focus:bg-white focus:border-black focus:ring-0 transition"
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <!-- CONFIRM PASSWORD -->
        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />

            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-2 block w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200
                       focus:bg-white focus:border-black focus:ring-0 transition"
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- ACTION -->
        <div class="flex items-center justify-between pt-2">

            <x-primary-button
                class="px-6 py-3 rounded-xl bg-black hover:bg-gray-800 transition shadow-sm"
            >
                {{ __('Update Password') }}
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-medium"
                >
                    {{ __('Password updated successfully.') }}
                </p>
            @endif

        </div>

    </form>

</section>