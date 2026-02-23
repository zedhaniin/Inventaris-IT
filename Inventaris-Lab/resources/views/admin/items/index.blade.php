<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="font-bold text-2xl text-white leading-tight font-instrument slide-up">
                {{ __('Manajemen Barang') }}
            </h2>
            <a href="{{ route('admin.items.create') }}" class="px-6 py-2.5 bg-gradient-to-r from-lany-blue to-lany-blue-accent hover:shadow-[0_0_20px_rgba(59,130,246,0.5)] text-white rounded-xl transition-all duration-300 text-sm font-bold flex items-center gap-2 slide-up delay-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Barang
            </a>
        </div>
    </x-slot>

    <div class="glass-card overflow-hidden fade-in">
        <div class="p-6">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/50 text-emerald-500 rounded-xl flex items-center gap-3 slide-up">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Search Bar -->
            <form method="GET" action="{{ route('admin.items.index') }}" class="mb-8">
                <div class="relative max-w-md group slide-up">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-500 group-focus-within:text-lany-blue transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau brand barang..." 
                        class="block w-full pl-10 pr-3 py-2.5 bg-gray-800/50 border border-gray-700/50 text-white placeholder-gray-500 rounded-xl focus:ring-2 focus:ring-lany-blue focus:border-transparent transition-all outline-none">
                    
                    @if(request('search'))
                        <a href="{{ route('admin.items.index') }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-800/50">
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider">Info Barang</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider">Kategori</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider text-center">Brand</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider text-center">Stok</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        @forelse($items as $item)
                            <tr class="group hover:bg-gray-800/20 transition-all duration-300">
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-14 h-14 rounded-xl bg-gray-800 overflow-hidden border border-gray-700/50 group-hover:border-lany-blue/30 transition-colors">
                                            @if($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-600">
                                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-white group-hover:text-lany-blue-accent transition-colors">{{ $item->name }}</h4>
                                            <p class="text-xs text-gray-500 mt-0.5">ID: #{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 bg-lany-blue/10 text-lany-blue text-[10px] font-bold uppercase tracking-wider rounded-lg border border-lany-blue/20">
                                        {{ $item->category->name }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm text-gray-400 text-center font-medium">
                                    {{ $item->brand }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <div class="inline-flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full {{ $item->stock < 5 ? 'bg-red-500 animate-pulse' : 'bg-emerald-500' }}"></div>
                                        <span class="text-sm font-bold {{ $item->stock < 5 ? 'text-red-400' : 'text-emerald-400' }}">
                                            {{ $item->stock }}
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.items.edit', $item) }}" class="p-2 bg-gray-800/50 hover:bg-lany-blue/20 text-gray-400 hover:text-lany-blue rounded-xl border border-gray-700/50 transition-all duration-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>
                                        <form action="{{ route('admin.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 bg-gray-800/50 hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-xl border border-gray-700/50 transition-all duration-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 rounded-full bg-gray-800/50 flex items-center justify-center text-gray-600 mb-4 border border-gray-700/50">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                        </div>
                                        <h3 class="text-xl font-bold text-gray-400">Barang Kosong</h3>
                                        <p class="text-gray-500 mt-1">Belum ada barang yang terdaftar di sistem.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
