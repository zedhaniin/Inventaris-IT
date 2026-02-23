<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Barang') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto bg-lany-card-bg overflow-hidden shadow-sm sm:rounded-lg border border-gray-800">
        <div class="p-6 text-gray-100">
            <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Form Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Name -->
                    <div class="col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nama Barang</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" class="w-full bg-lany-dark-grey text-white border-gray-700 rounded-md focus:border-lany-blue focus:ring-lany-blue" required autofocus>
                        @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-300 mb-1">Kategori</label>
                        <select name="category_id" id="category_id" class="w-full bg-lany-dark-grey text-white border-gray-700 rounded-md focus:border-lany-blue focus:ring-lany-blue" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Brand -->
                    <div>
                        <label for="brand" class="block text-sm font-medium text-gray-300 mb-1">Brand / Merk</label>
                        <input type="text" name="brand" id="brand" value="{{ old('brand', $item->brand) }}" class="w-full bg-lany-dark-grey text-white border-gray-700 rounded-md focus:border-lany-blue focus:ring-lany-blue" required>
                        @error('brand') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Stock -->
                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-300 mb-1">Stok Saat Ini (Edit Manual)</label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', $item->stock) }}" min="0" class="w-full bg-lany-dark-grey text-white border-gray-700 rounded-md focus:border-lany-blue focus:ring-lany-blue" required>
                        <p class="text-xs text-gray-500 mt-1">Stok akan berkurang otomatis saat peminjaman disetujui.</p>
                        @error('stock') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Image -->
                    <div class="col-span-2">
                        <label for="image" class="block text-sm font-medium text-gray-300 mb-1">Ganti Gambar (Opsional)</label>
                        
                         @if($item->image)
                            <div class="mb-2">
                                <span class="text-xs text-gray-400 block mb-1">Gambar saat ini:</span>
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Preview" class="h-20 w-20 object-cover rounded border border-gray-700">
                            </div>
                        @endif

                        <input type="file" name="image" id="image" class="w-full bg-lany-dark-grey text-gray-300 border border-gray-700 rounded-md p-2 focus:border-lany-blue focus:ring-lany-blue">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max: 2MB.</p>
                        @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end mt-6">
                    <a href="{{ route('admin.items.index') }}" class="text-gray-400 hover:text-white mr-4 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-4 py-2 bg-lany-blue hover:bg-lany-blue-accent text-white rounded-md transition-colors font-medium">
                        Update Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
