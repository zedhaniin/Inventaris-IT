<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Riwayat Peminjaman Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-lany-card-bg overflow-hidden shadow-sm sm:rounded-lg border border-gray-800">
                <div class="p-6 text-gray-100">
                    
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-500/10 border border-green-500/50 text-green-500 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-800">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-lany-dark-grey text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Barang</th>
                                    <th class="px-6 py-3 bg-lany-dark-grey text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-6 py-3 bg-lany-dark-grey text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Tgl Pinjam</th>
                                    <th class="px-6 py-3 bg-lany-dark-grey text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Tgl Kembali</th>
                                    <th class="px-6 py-3 bg-lany-dark-grey text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-lany-card-bg divide-y divide-gray-800">
                                @forelse($borrowings as $borrowing)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                            {{ $borrowing->item->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            {{ $borrowing->amount }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            {{ $borrowing->borrow_date }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            {{ $borrowing->return_date }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if($borrowing->status == 'pending')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-900 text-yellow-200">Pending</span>
                                            @elseif($borrowing->status == 'approved')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900 text-green-200">Disetujui</span>
                                            @elseif($borrowing->status == 'returned')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-900 text-blue-200">Dikembalikan</span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-900 text-red-200">Ditolak</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            Belum ada riwayat peminjaman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $borrowings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
