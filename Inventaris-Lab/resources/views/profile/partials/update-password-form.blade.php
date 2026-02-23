<section>
    <header>
        <h2 class="text-xl font-bold text-white font-instrument">
            {{ __('Keamanan Akun') }}
        </h2>

        <p class="mt-2 text-sm text-gray-400">
            {{ __('Pastikan akun Anda menggunakan kata sandi yang panjang dan acak untuk tetap aman.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-8 space-y-6">
        @csrf
        @method('put')

        <div class="max-w-md">
            <x-input-label for="update_password_current_password" :value="__('Kata Sandi Saat Ini')" class="text-gray-300 font-medium mb-2" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="block w-full bg-gray-900/50 border-gray-700/50 text-white focus:ring-lany-blue" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="max-w-md">
            <x-input-label for="update_password_password" :value="__('Kata Sandi Baru')" class="text-gray-300 font-medium mb-2" />
            <x-text-input id="update_password_password" name="password" type="password" class="block w-full bg-gray-900/50 border-gray-700/50 text-white focus:ring-lany-blue" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="max-w-md">
            <x-input-label for="update_password_password_confirmation" :value="__('Konfirmasi Kata Sandi Baru')" class="text-gray-300 font-medium mb-2" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="block w-full bg-gray-900/50 border-gray-700/50 text-white focus:ring-lany-blue" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 pt-4">
            <x-primary-button class="bg-lany-blue hover:bg-lany-blue-accent text-white shadow-lg shadow-lany-blue/20">
                {{ __('Perbarui Kata Sandi') }}
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-emerald-500 font-medium flex items-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ __('Tersimpan.') }}
                </p>
            @endif
        </div>
    </form>
</section>
