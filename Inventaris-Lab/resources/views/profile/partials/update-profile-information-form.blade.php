<section>
    <header>
        <h2 class="text-xl font-bold text-white font-instrument">
            {{ __('Informasi Profil') }}
        </h2>

        <p class="mt-2 text-sm text-gray-400">
            {{ __("Perbarui informasi profil akun dan alamat email Anda.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-8 space-y-6">
        @csrf
        @method('patch')

        <div class="max-w-md">
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-gray-300 font-medium mb-2" />
            <x-text-input id="name" name="name" type="text" class="block w-full bg-gray-900/50 border-gray-700/50 text-white focus:ring-lany-blue" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="max-w-md">
            <x-input-label for="email" :value="__('Alamat Email')" class="text-gray-300 font-medium mb-2" />
            <x-text-input id="email" name="email" type="email" class="block w-full bg-gray-900/50 border-gray-700/50 text-white focus:ring-lany-blue" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 p-4 bg-amber-500/5 border border-amber-500/20 rounded-xl">
                    <p class="text-sm text-amber-500/80">
                        {{ __('Email Anda belum terverifikasi.') }}

                        <button form="send-verification" class="block mt-2 underline text-xs text-amber-500 hover:text-amber-400 font-bold uppercase tracking-wider">
                            {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-bold text-xs text-emerald-500 uppercase">
                            {{ __('Link verifikasi baru telah dikirimkan ke alamat email Anda.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4">
            <x-primary-button class="bg-lany-blue hover:bg-lany-blue-accent text-white shadow-lg shadow-lany-blue/20">
                {{ __('Simpan Perubahan') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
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
