<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Form Peminjaman Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-lany-card-bg overflow-hidden shadow-sm sm:rounded-lg border border-gray-800">
                <div class="p-6 text-gray-100">
                    
                    <!-- Item Info Card -->
                    <div class="flex items-center space-x-4 mb-6 p-4 bg-lany-dark-grey rounded-lg">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <div class="w-16 h-16 bg-gray-800 rounded flex items-center justify-center text-gray-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        <div>
                            <h3 class="text-lg font-bold text-white">{{ $item->name }}</h3>
                            <p class="text-sm text-gray-400">Stok Tersedia: <span class="text-lany-blue-accent font-bold">{{ $item->stock }}</span></p>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="mb-4 p-4 bg-red-500/10 border border-red-500/50 text-red-500 rounded-lg">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('borrow.store', $item) }}">
                        @csrf
                        
                        <!-- Create Form Grid -->
                        <div class="space-y-4">
                            <!-- Amount -->
                            <div>
                                <label for="amount" class="block text-sm font-medium text-gray-300 mb-1">Jumlah Pinjam</label>
                                <input type="number" name="amount" id="amount" value="{{ old('amount', 1) }}" min="1" max="{{ $item->stock }}" class="w-full bg-lany-dark-grey text-white border-gray-700 rounded-md focus:border-lany-blue focus:ring-lany-blue" required>
                                @error('amount') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Dates -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="borrow_date" class="block text-sm font-medium text-gray-300 mb-1">Tanggal Pinjam</label>
                                    <input type="date" name="borrow_date" id="borrow_date" value="{{ old('borrow_date') }}" class="w-full bg-lany-dark-grey text-white border-gray-700 rounded-md focus:border-lany-blue focus:ring-lany-blue" required>
                                    @error('borrow_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="flex-1">
                                    <label for="return_date" class="block text-sm font-medium text-gray-400 mb-1">Tanggal Kembali</label>
                                    <input type="date" name="return_date" id="return_date" value="{{ old('return_date') }}" class="w-full bg-lany-dark-grey text-white border-gray-700 rounded-md focus:border-lany-blue focus:ring-lany-blue" required>
                                    @error('return_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('catalog') }}" class="text-gray-400 hover:text-white mr-4 transition-colors">
                                Batal
                            </a>
                            <button type="submit" class="px-4 py-2 bg-lany-blue hover:bg-lany-blue-accent text-white rounded-md transition-colors font-medium">
                                Ajukan Peminjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
