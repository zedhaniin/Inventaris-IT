<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard Overview') }}
        </h2>
    </x-slot>

    {{-- Hero Section for Admin --}}
    <div class="relative overflow-hidden -mx-6 -mt-6 mb-8">
        <div class="hero-gradient grid-pattern px-8 py-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="slide-up">
                    <h1 class="text-3xl font-bold text-white">Dashboard Overview</h1>
                    <p class="text-gray-400 mt-1">Selamat datang kembali, {{ Auth::user()->name }}. Pantau inventaris Anda hari ini.</p>
                </div>
                <div class="flex gap-3 slide-up delay-100">
                    <div class="px-4 py-2 glass-card border-gray-700/50 flex flex-col items-center min-w-[100px]">
                        <span class="text-xs text-gray-500 uppercase tracking-wider font-bold">Total User</span>
                        <span class="text-xl font-bold text-white">{{ $totalUsers }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Items -->
        <div class="glass-card p-6 glow-border hover-lift group fade-in">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-400">Total Barang</p>
                    <h3 class="text-3xl font-bold text-white mt-1 group-hover:text-lany-blue-accent transition-colors">{{ $totalItems }}</h3>
                </div>
                <div class="p-3 bg-gray-800/50 rounded-2xl group-hover:bg-lany-blue/20 transition-all duration-300 border border-gray-700/30">
                    <svg class="w-6 h-6 text-lany-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="glass-card p-6 glow-border hover-lift group fade-in delay-100">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-400">Kategori</p>
                    <h3 class="text-3xl font-bold text-white mt-1 group-hover:text-lany-blue-accent transition-colors">{{ $totalCategories }}</h3>
                </div>
                <div class="p-3 bg-gray-800/50 rounded-2xl group-hover:bg-lany-blue/20 transition-all duration-300 border border-gray-700/30">
                    <svg class="w-6 h-6 text-lany-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Active Borrowings -->
        <div class="glass-card p-6 glow-border hover-lift group fade-in delay-200">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-400">Peminjaman Aktif</p>
                    <h3 class="text-3xl font-bold text-white mt-1 group-hover:text-emerald-400 transition-colors">{{ $totalBorrowings }}</h3>
                </div>
                <div class="p-3 bg-gray-800/50 rounded-2xl group-hover:bg-emerald-500/20 transition-all duration-300 border border-emerald-500/10">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Pending Requests -->
        <div class="glass-card p-6 glow-border hover-lift group fade-in delay-300">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-400">Menunggu Approval</p>
                    <h3 class="text-3xl font-bold text-white mt-1 group-hover:text-amber-400 transition-colors">{{ $pendingBorrowings }}</h3>
                </div>
                <div class="p-3 bg-gray-800/50 rounded-2xl group-hover:bg-amber-500/20 transition-all duration-300 border border-amber-500/10">
                     <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pb-8">
        <!-- Recent Borrowings -->
        <div class="lg:col-span-2 glass-card p-6 fade-in delay-200">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-lany-blue/10 flex items-center justify-center text-lany-blue border border-lany-blue/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">Peminjaman Terbaru</h3>
                </div>
                <a href="{{ route('admin.borrowings.index') }}" class="text-sm text-lany-blue-accent hover:text-white transition-colors flex items-center gap-1 group/link">
                    Lihat Semua
                    <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-800/50">
                            <th class="pb-3 px-2 font-medium text-xs uppercase tracking-wider">Peminjam</th>
                            <th class="pb-3 px-2 font-medium text-xs uppercase tracking-wider">Barang</th>
                            <th class="pb-3 px-2 font-medium text-xs uppercase tracking-wider text-center">Status</th>
                            <th class="pb-3 px-2 font-medium text-xs uppercase tracking-wider text-right">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        @forelse($recentBorrowings as $borrowing)
                            <tr class="group/tr hover:bg-gray-800/20 transition-colors">
                                <td class="py-4 px-2">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center text-xs font-bold text-gray-400 group-hover/tr:text-white transition-colors">
                                            {{ substr($borrowing->user->name, 0, 1) }}
                                        </div>
                                        <span class="text-sm text-gray-300 font-medium">{{ $borrowing->user->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-2 text-sm text-gray-400 group-hover/tr:text-gray-200 transition-colors">
                                    {{ $borrowing->item->name }}
                                </td>
                                <td class="py-4 px-2 text-center">
                                     @if($borrowing->status == 'pending')
                                        <span class="px-2 py-1 bg-amber-500/10 text-amber-500 text-[10px] font-bold uppercase tracking-wider rounded-full border border-amber-500/20">Pending</span>
                                    @elseif($borrowing->status == 'approved')
                                        <span class="px-2 py-1 bg-emerald-500/10 text-emerald-500 text-[10px] font-bold uppercase tracking-wider rounded-full border border-emerald-500/20">Dipinjam</span>
                                    @elseif($borrowing->status == 'returned')
                                        <span class="px-2 py-1 bg-lany-blue/10 text-lany-blue text-[10px] font-bold uppercase tracking-wider rounded-full border border-lany-blue/20">Selesai</span>
                                    @else
                                        <span class="px-2 py-1 bg-red-500/10 text-red-500 text-[10px] font-bold uppercase tracking-wider rounded-full border border-red-500/20">Ditolak</span>
                                    @endif
                                </td>
                                <td class="py-4 px-2 text-sm text-gray-500 text-right">{{ $borrowing->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-700 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                        <p class="text-gray-600 text-sm">Belum ada aktivitas baru.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Side Cards Column -->
        <div class="flex flex-col gap-6">
            <!-- Low Stock Items -->
            <div class="glass-card p-6 fade-in delay-300">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-red-500/10 flex items-center justify-center text-red-500 border border-red-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-white font-instrument">Stok Menipis</h3>
                </div>
                
                <div class="space-y-4">
                    @forelse($lowStockItems as $item)
                        <div class="group flex items-center gap-4 p-2 rounded-xl hover:bg-gray-800/30 transition-colors border border-transparent hover:border-gray-800">
                             <div class="w-12 h-12 rounded-lg bg-gray-800 overflow-hidden relative">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-600">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                             </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-bold text-gray-200 truncate group-hover:text-white transition-colors">{{ $item->name }}</h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs px-1.5 py-0.5 rounded bg-red-500/10 text-red-500 border border-red-500/20 font-medium">Sisa: {{ $item->stock }}</span>
                                    <span class="text-[10px] text-gray-500 font-medium uppercase tracking-tighter">{{ $item->category->name }}</span>
                                </div>
                            </div>
                            <a href="{{ route('admin.items.edit', $item) }}" class="p-2 text-gray-600 hover:text-lany-blue transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </a>
                        </div>
                    @empty
                        <div class="text-center text-gray-600 py-6">
                            <svg class="w-10 h-10 mx-auto mb-2 text-emerald-500/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-sm">Semua stok barang aman.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Info -->
            <div class="glass-card p-6 bg-gradient-to-br from-lany-blue/10 to-transparent border-lany-blue/20">
                <h4 class="text-sm font-bold text-white mb-2">Tips Admin</h4>
                <p class="text-xs text-gray-400 leading-relaxed">Jangan lupa untuk segera memproses pengajuan peminjaman agar flow inventaris tetap lancar!</p>
            </div>
        </div>
    </div>
</x-admin-layout>
