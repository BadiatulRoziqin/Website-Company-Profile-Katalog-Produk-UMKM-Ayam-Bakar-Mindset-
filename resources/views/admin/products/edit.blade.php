@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Edit Produk</h3>
                    <p class="text-sm text-gray-600">Perbarui informasi produk {{ $product->name }}</p>
                </div>
                <a href="{{ route('admin.products.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 m-6">
                <div class="flex">
                    <div class="text-red-400">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Terjadi kesalahan!</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Image Upload -->
                <div class="lg:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Produk</label>
                    <div class="flex flex-col items-center">
                        <!-- Current Image Preview -->
                        <div class="mb-4">
                            @if($product->image)
                                <img id="image-preview" src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-64 h-64 object-cover rounded-lg border border-gray-300">
                            @else
                                <div id="image-preview" class="w-64 h-64 bg-gray-200 rounded-lg flex items-center justify-center border border-gray-300">
                                    <div class="text-center">
                                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-gray-500 text-sm">Belum ada gambar</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <!-- File Input -->
                        <input type="file" 
                               id="image" 
                               name="image" 
                               accept="image/*"
                               onchange="previewImage(this)"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF hingga 2MB. Kosongkan jika tidak ingin mengubah gambar.</p>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="lg:col-span-1 space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Produk *</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $product->name) }}"
                               required 
                               placeholder="Contoh: Nasi Gudeg Spesial"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>


                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Harga *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input type="number" 
                                   id="price" 
                                   name="price" 
                                   value="{{ old('price', $product->price) }}"
                                   min="0"
                                   step="1000"
                                   required 
                                   placeholder="15000"
                                   class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Masukkan harga dalam rupiah (tanpa titik atau koma)</p>
                    </div>

                    <!-- Featured Product -->
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="is_featured" 
                               name="is_featured" 
                               value="1"
                               {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_featured" class="ml-2 block text-sm text-gray-700">
                            Jadikan produk unggulan
                            <span class="text-gray-500 text-xs block">Produk unggulan akan ditampilkan di halaman utama</span>
                        </label>
                    </div>

                    <!-- Product Statistics -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h5 class="text-sm font-medium text-gray-900 mb-2">Statistik Produk</h5>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-600">Total Tayangan</p>
                                <p class="font-semibold text-gray-900">{{ $product->views ? $product->views->count() : 0 }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Dibuat</p>
                                <p class="font-semibold text-gray-900">{{ $product->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Produk *</label>
                <textarea id="description" 
                          name="description" 
                          rows="6"
                          required 
                          placeholder="Jelaskan detail produk Anda, bahan yang digunakan, cara penyajian, keunggulan, dll..."
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('description', $product->description) }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Berikan deskripsi yang menarik dan informatif tentang produk Anda</p>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <div class="flex space-x-3">
                    <a href="{{ route('admin.products.index') }}" 
                       class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
                        Batal
                    </a>
                    <a href="{{ route('products.show', $product->id) }}" target="_blank"
                       class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-200">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Lihat Produk
                    </a>
                </div>
                <button type="submit" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Preview Card -->
    <div class="mt-6 bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h4 class="text-lg font-medium text-gray-900">Preview Produk</h4>
            <p class="text-sm text-gray-600">Pratinjau bagaimana produk akan tampil di katalog</p>
        </div>
        <div class="p-6">
            <div class="max-w-sm mx-auto bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="aspect-w-16 aspect-h-12">
                    <div id="preview-image" class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        @else
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        @endif
                    </div>
                </div>
                <div class="p-4">
                    <h5 id="preview-name" class="text-lg font-semibold text-gray-900 mb-1">{{ $product->name }}</h5>
                    <p id="preview-description" class="text-gray-600 text-sm mb-3">{{ Str::limit($product->description, 100) }}</p>
                    <div class="flex items-center justify-between">
                        <span id="preview-price" class="text-xl font-bold text-green-600">{{ $product->formatted_price }}</span>
                        <div id="preview-featured" class="{{ $product->is_featured ? '' : 'hidden' }}">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                Unggulan
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    const previewCard = document.getElementById('preview-image');
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const imgHTML = `<img src="${e.target.result}" alt="Preview" class="w-64 h-64 object-cover rounded-lg border border-gray-300">`;
            preview.innerHTML = imgHTML;
            previewCard.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-full h-48 object-cover">`;
        };
        reader.readAsDataURL(file);
    }
}

// Live preview updates
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const priceInput = document.getElementById('price');
    const descriptionInput = document.getElementById('description');
    const featuredInput = document.getElementById('is_featured');
    
    const previewName = document.getElementById('preview-name');
    const previewPrice = document.getElementById('preview-price');
    const previewDescription = document.getElementById('preview-description');
    const previewFeatured = document.getElementById('preview-featured');
    
    nameInput.addEventListener('input', function() {
        previewName.textContent = this.value || '{{ $product->name }}';
    });
    
    priceInput.addEventListener('input', function() {
        const price = parseInt(this.value) || 0;
        previewPrice.textContent = 'Rp ' + price.toLocaleString('id-ID');
    });
    
    descriptionInput.addEventListener('input', function() {
        const desc = this.value || '{{ $product->description }}';
        previewDescription.textContent = desc.length > 100 ? desc.substring(0, 100) + '...' : desc;
    });
    
    featuredInput.addEventListener('change', function() {
        if (this.checked) {
            previewFeatured.classList.remove('hidden');
        } else {
            previewFeatured.classList.add('hidden');
        }
    });
});
</script>
@endsection
