<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Kategori') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto bg-lany-card-bg overflow-hidden shadow-sm sm:rounded-lg border border-gray-800">
        <div class="p-6 text-gray-100">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nama Kategori</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="w-full bg-lany-dark-grey text-white border-gray-700 rounded-md focus:border-lany-blue focus:ring-lany-blue" required autofocus>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end mt-6">
                    <a href="{{ route('admin.categories.index') }}" class="text-gray-400 hover:text-white mr-4 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-4 py-2 bg-lany-blue hover:bg-lany-blue-accent text-white rounded-md transition-colors font-medium">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
