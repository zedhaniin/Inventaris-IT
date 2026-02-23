<x-app-layout>
    {{-- Hero Section --}}
    <section class="relative min-h-[85vh] flex items-center justify-center overflow-hidden hero-gradient grid-pattern">
        {{-- Decorative floating elements --}}
        <div class="floating-dot w-3 h-3 top-20 left-[15%]" style="animation-delay: 0s;"></div>
        <div class="floating-dot w-2 h-2 top-40 right-[20%]" style="animation-delay: 2s;"></div>
        <div class="floating-dot w-4 h-4 bottom-32 left-[25%]" style="animation-delay: 4s;"></div>
        <div class="floating-dot w-2 h-2 bottom-20 right-[30%]" style="animation-delay: 1s;"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            {{-- Badge --}}
            <div class="slide-up delay-100">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-medium bg-lany-blue/10 text-lany-blue-accent border border-lany-blue/20 mb-8">
                    <span class="w-2 h-2 bg-lany-blue-accent rounded-full mr-2 animate-pulse"></span>
                    Sistem Inventaris Laboratorium
                </span>
            </div>

            {{-- Heading --}}
            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-bold tracking-tight mb-6 slide-up delay-200">
                <span class="text-white">Kelola Inventaris</span>
                <br>
                <span class="gradient-text">Lab Dengan Mudah</span>
            </h1>

            {{-- Subtitle --}}
            <p class="text-lg sm:text-xl text-gray-400 max-w-2xl mx-auto mb-10 leading-relaxed slide-up delay-300">
                Platform digital untuk pencatatan, peminjaman, dan pengelolaan barang laboratorium secara efisien dan terorganisir.
            </p>

            {{-- CTA Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 slide-up delay-400">
                <a href="{{ route('catalog') }}" class="group px-8 py-3.5 bg-gradient-to-r from-lany-blue to-lany-blue-accent text-white font-semibold rounded-xl hover:shadow-xl hover:shadow-lany-blue/25 transition-all duration-300 flex items-center space-x-2">
                    <span>Lihat Katalog</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                @guest
                    <a href="{{ route('login') }}" class="px-8 py-3.5 text-gray-300 font-semibold rounded-xl border border-gray-700 hover:border-gray-500 hover:text-white hover:bg-white/5 transition-all duration-300">
                        Masuk Akun
                    </a>
                @endguest
            </div>

            {{-- Stats Preview --}}
            <div class="grid grid-cols-3 gap-6 mt-16 max-w-lg mx-auto slide-up delay-500">
                <div class="text-center">
                    <div class="text-2xl sm:text-3xl font-bold text-white">{{ $totalItems }}+</div>
                    <div class="text-xs sm:text-sm text-gray-500 mt-1">Barang</div>
                </div>
                <div class="text-center border-x border-gray-800">
                    <div class="text-2xl sm:text-3xl font-bold text-white">{{ $totalCategories }}</div>
                    <div class="text-xs sm:text-sm text-gray-500 mt-1">Kategori</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl sm:text-3xl font-bold text-white">{{ $totalUsers }}+</div>
                    <div class="text-xs sm:text-sm text-gray-500 mt-1">Pengguna</div>
                </div>
            </div>
        </div>

        {{-- Bottom gradient fade --}}
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-lany-black to-transparent"></div>
    </section>

    {{-- Features Section --}}
    <section class="py-24 px-4 sm:px-6 lg:px-8 relative">
        <div class="max-w-6xl mx-auto">
            {{-- Section Header --}}
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Fitur Unggulan</h2>
                <p class="text-gray-400 max-w-xl mx-auto">Semua yang kamu butuhkan untuk mengelola inventaris laboratorium dalam satu platform.</p>
            </div>

            {{-- Feature Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Feature 1: Katalog --}}
                <div class="glass-card p-8 glow-border hover-lift group">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-lany-blue/20 to-lany-blue-accent/20 flex items-center justify-center mb-6 group-hover:from-lany-blue/30 group-hover:to-lany-blue-accent/30 transition-all">
                        <svg class="w-7 h-7 text-lany-blue-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Katalog Barang</h3>
                    <p class="text-gray-400 leading-relaxed">Jelajahi seluruh barang laboratorium yang tersedia lengkap dengan kategori, stok, dan detail informasi.</p>
                </div>

                {{-- Feature 2: Peminjaman --}}
                <div class="glass-card p-8 glow-border hover-lift group">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-green-500/20 flex items-center justify-center mb-6 group-hover:from-emerald-500/30 group-hover:to-green-500/30 transition-all">
                        <svg class="w-7 h-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Peminjaman Online</h3>
                    <p class="text-gray-400 leading-relaxed">Ajukan peminjaman barang secara online tanpa ribet. Cukup pilih barang, atur tanggal, dan tunggu persetujuan.</p>
                </div>

                {{-- Feature 3: Riwayat --}}
                <div class="glass-card p-8 glow-border hover-lift group">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-violet-500/20 to-purple-500/20 flex items-center justify-center mb-6 group-hover:from-violet-500/30 group-hover:to-purple-500/30 transition-all">
                        <svg class="w-7 h-7 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Tracking Riwayat</h3>
                    <p class="text-gray-400 leading-relaxed">Pantau status peminjaman kamu secara real-time. Dari pending hingga dikembalikan, semua tercatat rapi.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- How It Works Section --}}
    <section class="py-24 px-4 sm:px-6 lg:px-8 relative">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Cara Kerja</h2>
                <p class="text-gray-400">Proses peminjaman yang simpel dan transparan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                @php
                    $steps = [
                        ['icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z', 'title' => 'Cari Barang', 'desc' => 'Temukan barang yang kamu butuhkan di katalog'],
                        ['icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z', 'title' => 'Isi Form', 'desc' => 'Lengkapi form peminjaman dengan jumlah & tanggal'],
                        ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Tunggu Approval', 'desc' => 'Admin akan mereview dan menyetujui permintaan'],
                        ['icon' => 'M5 13l4 4L19 7', 'title' => 'Selesai!', 'desc' => 'Ambil barang dan gunakan sesuai kebutuhan'],
                    ];
                @endphp

                @foreach($steps as $index => $step)
                    <div class="text-center relative">
                        <div class="w-16 h-16 rounded-2xl bg-lany-card-bg border border-gray-800 flex items-center justify-center mx-auto mb-4 relative">
                            <svg class="w-7 h-7 text-lany-blue-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"></path></svg>
                            <span class="absolute -top-2 -right-2 w-6 h-6 bg-lany-blue text-white text-xs font-bold rounded-full flex items-center justify-center">{{ $index + 1 }}</span>
                        </div>
                        <h4 class="text-white font-semibold mb-1">{{ $step['title'] }}</h4>
                        <p class="text-gray-500 text-sm">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-24 px-4 sm:px-6 lg:px-8 relative">
        <div class="max-w-3xl mx-auto">
            <div class="glass-card p-12 text-center relative overflow-hidden animate-pulse-glow">
                {{-- Background glow --}}
                <div class="absolute inset-0 bg-gradient-to-br from-lany-blue/5 to-transparent pointer-events-none"></div>

                <div class="relative z-10">
                    <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">
                        Siap Untuk Memulai?
                    </h2>
                    <p class="text-gray-400 mb-8 max-w-lg mx-auto">
                        Daftar sekarang dan mulai kelola peminjaman barang laboratorium dengan mudah dan efisien.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('catalog') }}" class="px-8 py-3.5 bg-gradient-to-r from-lany-blue to-lany-blue-accent text-white font-semibold rounded-xl hover:shadow-xl hover:shadow-lany-blue/25 transition-all duration-300">
                            Jelajahi Katalog
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="px-8 py-3.5 text-gray-300 font-semibold rounded-xl border border-gray-700 hover:border-gray-500 hover:text-white hover:bg-white/5 transition-all duration-300">
                                Buat Akun Gratis
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-gray-800/50 py-8 px-4">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-2">
                <div class="w-6 h-6 rounded-md bg-gradient-to-br from-lany-blue to-lany-blue-accent flex items-center justify-center">
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <span class="text-sm font-semibold text-gray-400">INVENTARIS-IT</span>
            </div>
            <p class="text-sm text-gray-600">&copy; {{ date('Y') }} Inventaris Lab. All rights reserved.</p>
        </div>
    </footer>
</x-app-layout>
