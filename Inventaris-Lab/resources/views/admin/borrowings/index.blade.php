<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="font-bold text-2xl text-white leading-tight font-instrument slide-up">
                {{ __('Approval Peminjaman') }}
            </h2>
            <div class="p-2 glass-card bg-lany-blue/5 border-lany-blue/20 flex items-center gap-3 slide-up delay-100">
                <span class="text-xs text-gray-400 font-bold uppercase tracking-widest pl-2">Status Server:</span>
                <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs text-emerald-400 font-bold pr-2">Online</span>
            </div>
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
            
            @if(session('error'))
                 <div class="mb-6 p-4 bg-red-500/10 border border-red-500/50 text-red-500 rounded-xl flex items-center gap-3 slide-up">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Search Bar -->
            <form method="GET" action="{{ route('admin.borrowings.index') }}" class="mb-8">
                <div class="relative max-w-md group slide-up">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-500 group-focus-within:text-lany-blue transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama peminjam atau barang..." 
                        class="block w-full pl-10 pr-3 py-2.5 bg-gray-800/50 border border-gray-700/50 text-white placeholder-gray-500 rounded-xl focus:ring-2 focus:ring-lany-blue focus:border-transparent transition-all outline-none">
                    
                    @if(request('search'))
                        <a href="{{ route('admin.borrowings.index') }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </div>
            </form>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-800/50">
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider">User & Barang</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider text-center">Jumlah</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider text-center">Periode Pinjam</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider text-center">Status</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        @forelse($borrowings as $borrowing)
                            <tr class="group hover:bg-gray-800/20 transition-all duration-300">
                                <td class="py-4 px-4">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-white group-hover:text-lany-blue-accent transition-colors">{{ $borrowing->user->name }}</span>
                                        <span class="text-xs text-gray-500 flex items-center gap-1 mt-1">
                                            <svg class="w-3 h-3 text-lany-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                            {{ $borrowing->item->name }}
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="text-sm font-bold text-gray-300">{{ $borrowing->amount }}</span>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <div class="flex flex-col items-center">
                                        <span class="text-[10px] uppercase font-bold text-gray-600">Jadwal</span>
                                        <div class="flex items-center gap-2 text-xs text-gray-400 mt-0.5">
                                            <span>{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M') }}</span>
                                            <svg class="w-3 h-3 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                            <span>{{ \Carbon\Carbon::parse($borrowing->return_date)->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @if($borrowing->status == 'pending')
                                        <span class="px-2.5 py-1 bg-amber-500/10 text-amber-500 text-[10px] font-bold uppercase tracking-wider rounded-lg border border-amber-500/20">Pending</span>
                                    @elseif($borrowing->status == 'approved')
                                        <span class="px-2.5 py-1 bg-emerald-500/10 text-emerald-500 text-[10px] font-bold uppercase tracking-wider rounded-lg border border-emerald-500/20">Dipinjam</span>
                                    @elseif($borrowing->status == 'returned')
                                        <span class="px-2.5 py-1 bg-lany-blue/10 text-lany-blue text-[10px] font-bold uppercase tracking-wider rounded-lg border border-lany-blue/20">Selesai</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-red-500/10 text-red-500 text-[10px] font-bold uppercase tracking-wider rounded-lg border border-red-500/20">Ditolak</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right font-medium">
                                    @if($borrowing->status == 'pending')
                                        <div class="flex justify-end gap-2 slide-up">
                                            <form action="{{ route('admin.borrowings.approve', $borrowing) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1.5 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-500 text-xs font-bold rounded-lg border border-emerald-500/20 transition-all duration-300">Setuju</button>
                                            </form>
                                            <form action="{{ route('admin.borrowings.reject', $borrowing) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1.5 bg-red-500/10 hover:bg-red-500/20 text-red-500 text-xs font-bold rounded-lg border border-red-500/20 transition-all duration-300">Tolak</button>
                                            </form>
                                        </div>
                                    @elseif($borrowing->status == 'approved')
                                        <form action="{{ route('admin.borrowings.return', $borrowing) }}" method="POST" class="slide-up">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-4 py-1.5 bg-lany-blue/10 hover:bg-lany-blue/20 text-lany-blue text-xs font-bold rounded-lg border border-lany-blue/20 transition-all duration-300">Terima Pengembalian</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-600 font-bold uppercase tracking-widest">- SELESAI -</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-full bg-gray-800/50 flex items-center justify-center text-gray-600 mb-4 border border-gray-700/50">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-400">Arsip Kosong</h3>
                                        <p class="text-gray-500 mt-1 text-sm">Belum ada data peminjaman yang masuk.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $borrowings->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
