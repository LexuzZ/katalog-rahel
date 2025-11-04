@php
    $product = $product ?? null;
@endphp

@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <strong class="font-bold">Oops! Ada kesalahan.</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-4">
    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nama Produk:</label>
    <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}"
           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('name') border-red-500 @enderror">
</div>

<div class="mb-4">
    <label for="category" class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
    <select name="category" id="category"
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('category') border-red-500 @enderror">
        <option value="">-- Pilih Kategori --</option>
        <option value="meubel" {{ old('category', $product->category ?? '') == 'meubel' ? 'selected' : '' }}>
            Meubel
        </option>
        <option value="elektronik" {{ old('category', $product->category ?? '') == 'elektronik' ? 'selected' : '' }}>
            Elektronik
        </option>
    </select>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <div>
        <label for="price" class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp):</label>
        <input type="number" name="price" id="price" value="{{ old('price', $product->price ?? '') }}"
               class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('price') border-red-500 @enderror">
    </div>
    <div>
        <label for="stock" class="block text-gray-700 text-sm font-bold mb-2">Stok:</label>
        <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock ?? 0) }}"
               class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('stock') border-red-500 @enderror">
    </div>
</div>

<div class="mb-4">
    <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi:</label>
    <textarea name="description" id="description" rows="4"
              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('description') border-red-500 @enderror">{{ old('description', $product->description ?? '') }}</textarea>
</div>
