<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Produk: ') . $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- 1. TAMBAHKAN enctype="multipart/form-data" -->
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <!-- Method spoofing untuk Update -->

                        <!-- Menampilkan Error Validasi -->
                        @if ($errors->any())
                            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded" role="alert">
                                <strong class="font-bold">Oops! Ada kesalahan.</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Field Nama -->
                        <div class="mt-4">
                            <x-input-label for="name" :value="__('Nama Produk')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $product->name ?? '')" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Field Kategori -->
                         <div class="mt-4">
                            <x-input-label for="category" :value="__('Kategori')" />
                            <select name="category" id="category" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="tv" {{ old('category', $product->category ?? '') == 'tv' ? 'selected' : '' }}>
                                    TV
                                </option>
                                <option value="kulkas" {{ old('category', $product->category ?? '') == 'kulkas' ? 'selected' : '' }}>
                                    Kulkas
                                </option>
                                <option value="freezer" {{ old('category', $product->category ?? '') == 'freezer' ? 'selected' : '' }}>
                                    Freezer
                                </option>
                                <option value="wc" {{ old('category', $product->category ?? '') == 'wc' ? 'selected' : '' }}>
                                    WC
                                </option>
                                <option value="springbad" {{ old('category', $product->category ?? '') == 'springbad' ? 'selected' : '' }}>
                                    Springbad
                                </option>
                                <option value="sofa" {{ old('category', $product->category ?? '') == 'sofa' ? 'selected' : '' }}>
                                    Sofa
                                </option>
                                <option value="meja" {{ old('category', $product->category ?? '') == 'meja' ? 'selected' : '' }}>
                                    Meja
                                </option>
                                <option value="lemari" {{ old('category', $product->category ?? '') == 'lemari' ? 'selected' : '' }}>
                                    Lemari
                                </option>
                                <option value="rak_dapur" {{ old('category', $product->category ?? '') == 'rak_dapur' ? 'selected' : '' }}>
                                    Rak Dapur
                                </option>
                                <option value="difan" {{ old('category', $product->category ?? '') == 'difan' ? 'selected' : '' }}>
                                    Difan
                                </option>
                            </select>
                            <x-input-error :messages="$errors->get('category')" class="mt-2" />
                        </div>

                        <!-- Field Harga & Stok (Grid) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <x-input-label for="price" :value="__('Harga (Rp)')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price', $product->price ?? '')" required />
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="stock" :value="__('Stok')" />
                                <x-text-input id="stock" class="block mt-1 w-full" type="number" name="stock" :value="old('stock', $product->stock ?? 0)" required />
                                <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                            </div>
                        </div>

                        <!-- 2. TAMBAHKAN INPUT FILE GAMBAR -->
                        <div class="mt-4">
                            <x-input-label for="image" :value="__('Ganti Gambar Produk (Opsional)')" />
                            <input id="image" name="image" type="file" class="block w-full mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"/>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <!-- 3. TAMPILKAN GAMBAR SAAT INI -->
                        @if ($product->image)
                            <div class="mt-4">
                                <span class="block text-sm font-medium text-gray-700">Gambar Saat Ini:</span>
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 mt-2 rounded-md object-cover">
                            </div>
                        @endif

                        <!-- Field Deskripsi -->
                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Deskripsi')" />
                            <textarea name="description" id="description" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $product->description ?? '') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                                Batal
                            </a>
                            <x-primary-button>
                                {{ __('Update Produk') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

