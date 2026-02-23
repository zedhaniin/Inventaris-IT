<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="font-bold text-2xl text-white leading-tight font-instrument slide-up">
                {{ __('Manajemen Kategori') }}
            </h2>
            <a href="{{ route('admin.categories.create') }}" class="px-6 py-2.5 bg-gradient-to-r from-lany-blue to-lany-blue-accent hover:shadow-[0_0_20px_rgba(59,130,246,0.5)] text-white rounded-xl transition-all duration-300 text-sm font-bold flex items-center gap-2 slide-up delay-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kategori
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

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-800/50">
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider">No</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider">Nama Kategori</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider text-center">Jumlah Item</th>
                            <th class="pb-4 px-4 font-bold text-xs uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        @forelse($categories as $index => $category)
                            <tr class="group hover:bg-gray-800/20 transition-all duration-300">
                                <td class="py-4 px-4 text-sm text-gray-500 font-medium">
                                    {{ str_pad($categories->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-lany-blue/10 flex items-center justify-center text-lany-blue border border-lany-blue/20">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                        </div>
                                        <span class="text-sm font-bold text-white group-hover:text-lany-blue-accent transition-colors">{{ $category->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="px-2.5 py-1 bg-gray-800/50 text-gray-300 text-[10px] font-bold uppercase tracking-wider rounded-lg border border-gray-700/50">
                                        {{ $category->items->count() }} Item
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="p-2 bg-gray-800/50 hover:bg-lany-blue/20 text-gray-400 hover:text-lany-blue rounded-xl border border-gray-700/50 transition-all duration-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');" class="inline">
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
                                <td colspan="4" class="py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-full bg-gray-800/50 flex items-center justify-center text-gray-600 mb-4 border border-gray-700/50">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-400">Kategori Kosong</h3>
                                        <p class="text-gray-500 mt-1">Belum ada kategori yang ditambahkan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
