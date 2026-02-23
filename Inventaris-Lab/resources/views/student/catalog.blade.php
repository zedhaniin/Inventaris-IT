<x-app-layout>
    {{-- Page Header --}}
    <div class="relative overflow-hidden">
        <div class="hero-gradient grid-pattern">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                    <div>
                        <h1 class="text-3xl sm:text-4xl font-bold text-white slide-up">Katalog Barang</h1>
                        <p class="text-gray-400 mt-2 slide-up delay-100">Jelajahi dan pinjam barang laboratorium yang tersedia.</p>
                    </div>
                    <div class="text-sm text-gray-500 slide-up delay-200">
                        {{ $items->total() }} barang ditemukan
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-4 pb-16">

        {{-- Search & Filter --}}
        <div class="glass-card p-5 mb-8 glow-border fade-in">
            <form method="GET" action="{{ route('catalog') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..." class="w-full pl-10 pr-4 py-2.5 bg-lany-dark-grey text-gray-200 border border-gray-700/50 rounded-xl focus:border-lany-blue focus:ring-lany-blue placeholder-gray-500 text-sm">
                </div>
                <div class="w-full md:w-52">
                    <select name="category_id" class="w-full px-4 py-2.5 bg-lany-dark-grey text-gray-200 border border-gray-700/50 rounded-xl focus:border-lany-blue focus:ring-lany-blue text-sm appearance-none cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-lany-blue to-lany-blue-accent hover:shadow-lg hover:shadow-lany-blue/20 text-white rounded-xl transition-all duration-200 font-medium text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Cari
                </button>
                @if(request('search') || request('category_id'))
                    <a href="{{ route('catalog') }}" class="px-6 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-xl transition-all duration-200 font-medium text-sm text-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Items Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @forelse($items as $item)
                <div class="glass-card overflow-hidden hover-lift glow-border group">
                    {{-- Image --}}
                    <div class="h-44 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="flex items-center justify-center h-full">
                                <div class="w-16 h-16 rounded-2xl bg-gray-700/50 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                </div>
                            </div>
                        @endif

                        {{-- Stock Badge --}}
                        <div class="absolute top-3 right-3">
                            @if($item->stock > 5)
                                <span class="px-2.5 py-1 bg-emerald-500/20 text-emerald-400 text-xs font-medium rounded-full border border-emerald-500/30 backdrop-blur-sm">
                                    Stok: {{ $item->stock }}
                                </span>
                            @elseif($item->stock > 0)
                                <span class="px-2.5 py-1 bg-amber-500/20 text-amber-400 text-xs font-medium rounded-full border border-amber-500/30 backdrop-blur-sm">
                                    Stok: {{ $item->stock }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-red-500/20 text-red-400 text-xs font-medium rounded-full border border-red-500/30 backdrop-blur-sm">
                                    Habis
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="p-5">
                        <div class="mb-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider bg-lany-blue/10 text-lany-blue-accent border border-lany-blue/20">
                                {{ $item->category->name }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-white mb-1 group-hover:text-lany-blue-accent transition-colors duration-200">{{ $item->name }}</h3>
                        <p class="text-gray-500 text-sm mb-4">{{ $item->brand }}</p>

                        @auth
                            @if($item->stock > 0)
                                <a href="{{ route('borrow.create', $item) }}" class="block w-full py-2.5 bg-gradient-to-r from-lany-blue to-lany-blue-accent text-white text-center rounded-xl transition-all duration-200 font-medium text-sm hover:shadow-lg hover:shadow-lany-blue/20">
                                    Pinjam Barang
                                </a>
                            @else
                                <div class="block w-full py-2.5 bg-gray-800/50 text-gray-500 text-center rounded-xl font-medium text-sm cursor-not-allowed">
                                    Stok Habis
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="group/btn block w-full py-2.5 bg-gray-800/80 hover:bg-gray-700 text-gray-400 hover:text-white text-center rounded-xl transition-all duration-200 font-medium text-sm border border-gray-700/50 hover:border-gray-600">
                                <span class="flex items-center justify-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                    Login untuk Pinjam
                                </span>
                            </a>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="glass-card p-16 text-center">
                        <div class="w-20 h-20 rounded-2xl bg-gray-800/50 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-300 mb-2">Tidak ada barang ditemukan</h3>
                        <p class="text-gray-500 mb-6">Coba ubah kata kunci pencarian atau filter kategori.</p>
                        <a href="{{ route('catalog') }}" class="inline-flex items-center px-5 py-2.5 bg-lany-blue/10 text-lany-blue-accent rounded-xl border border-lany-blue/20 hover:bg-lany-blue/20 transition-all text-sm font-medium">
                            Reset Filter
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-10">
            {{ $items->links() }}
        </div>
    </div>
</x-app-layout>
