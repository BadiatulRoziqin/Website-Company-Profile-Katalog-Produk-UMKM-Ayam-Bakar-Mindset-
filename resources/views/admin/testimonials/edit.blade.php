@extends('layouts.admin')

@section('title', 'Edit Testimoni')
@section('page-title', 'Edit Testimoni')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Edit Testimoni</h3>
                    <p class="text-sm text-gray-600">Perbarui testimoni dari {{ $testimonial->customer_name }}</p>
                </div>
                <a href="{{ route('admin.testimonials.index') }}" 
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
        <form method="POST" action="{{ route('admin.testimonials.update', $testimonial->id) }}" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Customer Information -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Pelanggan *</label>
                        <input type="text" 
                               id="customer_name" 
                               name="customer_name" 
                               value="{{ old('customer_name', $testimonial->customer_name) }}"
                               required 
                               placeholder="Contoh: Budi Santoso"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label for="customer_location" class="block text-sm font-medium text-gray-700 mb-2">Lokasi Pelanggan</label>
                        <input type="text" 
                               id="customer_location" 
                               name="customer_location" 
                               value="{{ old('customer_location', $testimonial->customer_location) }}"
                               placeholder="Contoh: Jakarta, Surabaya, Bandung"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- Rating -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Penilaian</h4>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Rating *</label>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-1" id="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" 
                                        onclick="setRating({{ $i }})"
                                        class="rating-star {{ $i <= old('rating', $testimonial->rating) ? 'text-yellow-400' : 'text-gray-300' }} hover:text-yellow-400 transition duration-200">
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </button>
                            @endfor
                        </div>
                        <span id="rating-text" class="text-sm text-gray-600">{{ old('rating', $testimonial->rating) }}/5</span>
                    </div>
                    <input type="hidden" id="rating" name="rating" value="{{ old('rating', $testimonial->rating) }}" required>
                    <p class="text-xs text-gray-500 mt-1">Klik pada bintang untuk memberikan rating</p>
                </div>

                <!-- Testimonial Statistics -->
                <div class="bg-gray-50 rounded-lg p-4 mt-4">
                    <h5 class="text-sm font-medium text-gray-900 mb-2">Informasi Testimoni</h5>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600">Dibuat</p>
                            <p class="font-semibold text-gray-900">{{ $testimonial->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Terakhir diubah</p>
                            <p class="font-semibold text-gray-900">{{ $testimonial->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial Content -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Isi Testimoni</h4>
                
                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Pesan Testimoni *</label>
                    <textarea id="message" 
                              name="message" 
                              rows="6"
                              required 
                              placeholder="Tulis testimoni dari pelanggan di sini. Contoh: Produknya sangat berkualitas dan pelayanannya ramah. Saya pasti akan kembali lagi!"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('message', $testimonial->message) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Tulis testimoni yang autentik dan informatif</p>
                </div>
            </div>

            <!-- Settings -->
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan</h4>
                
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="is_featured" 
                           name="is_featured" 
                           value="1"
                           {{ old('is_featured', $testimonial->is_featured) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="is_featured" class="ml-2 block text-sm text-gray-700">
                        Jadikan testimoni unggulan
                        <span class="text-gray-500 text-xs block">Testimoni unggulan akan ditampilkan di halaman utama</span>
                    </label>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('admin.testimonials.index') }}" 
                   class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
                    Batal
                </a>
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
            <h4 class="text-lg font-medium text-gray-900">Preview Testimoni</h4>
            <p class="text-sm text-gray-600">Pratinjau bagaimana testimoni akan tampil di website</p>
        </div>
        <div class="p-6">
            <div class="max-w-lg mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                            <span id="preview-initial" class="text-white font-semibold text-lg">{{ substr($testimonial->customer_name, 0, 1) }}</span>
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <h5 id="preview-name" class="font-semibold text-gray-900">{{ $testimonial->customer_name }}</h5>
                                <p id="preview-location" class="text-sm text-gray-600">{{ $testimonial->customer_location ?: 'Lokasi' }}</p>
                            </div>
                            <div id="preview-featured" class="{{ $testimonial->is_featured ? '' : 'hidden' }}">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    Unggulan
                                </span>
                            </div>
                        </div>
                        <div id="preview-rating" class="flex items-center mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $testimonial->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <p id="preview-message" class="text-gray-700 italic">"{{ $testimonial->message }}"</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentRating = {{ old('rating', $testimonial->rating) }};

function setRating(rating) {
    currentRating = rating;
    document.getElementById('rating').value = rating;
    
    const stars = document.querySelectorAll('.rating-star');
    const ratingText = document.getElementById('rating-text');
    
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('text-gray-300');
            star.classList.add('text-yellow-400');
        } else {
            star.classList.remove('text-yellow-400');
            star.classList.add('text-gray-300');
        }
    });
    
    const ratingLabels = ['', 'Sangat Buruk', 'Buruk', 'Cukup', 'Baik', 'Sangat Baik'];
    ratingText.textContent = `${rating}/5 - ${ratingLabels[rating]}`;
    
    updatePreviewRating();
}

function updatePreviewRating() {
    const previewRating = document.getElementById('preview-rating');
    previewRating.innerHTML = '';
    
    for (let i = 1; i <= 5; i++) {
        const star = document.createElement('svg');
        star.className = `w-4 h-4 ${i <= currentRating ? 'text-yellow-400' : 'text-gray-300'}`;
        star.setAttribute('fill', 'currentColor');
        star.setAttribute('viewBox', '0 0 20 20');
        star.innerHTML = '<path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>';
        previewRating.appendChild(star);
    }
}

// Live preview updates
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('customer_name');
    const locationInput = document.getElementById('customer_location');
    const messageInput = document.getElementById('message');
    const featuredInput = document.getElementById('is_featured');
    
    const previewName = document.getElementById('preview-name');
    const previewLocation = document.getElementById('preview-location');
    const previewMessage = document.getElementById('preview-message');
    const previewInitial = document.getElementById('preview-initial');
    const previewFeatured = document.getElementById('preview-featured');
    
    nameInput.addEventListener('input', function() {
        const name = this.value || '{{ $testimonial->customer_name }}';
        previewName.textContent = name;
        previewInitial.textContent = name.charAt(0).toUpperCase();
    });
    
    locationInput.addEventListener('input', function() {
        previewLocation.textContent = this.value || 'Lokasi';
    });
    
    messageInput.addEventListener('input', function() {
        const message = this.value || '{{ $testimonial->message }}';
        previewMessage.textContent = `"${message}"`;
    });
    
    featuredInput.addEventListener('change', function() {
        if (this.checked) {
            previewFeatured.classList.remove('hidden');
        } else {
            previewFeatured.classList.add('hidden');
        }
    });
    
    // Initialize current rating display
    const ratingLabels = ['', 'Sangat Buruk', 'Buruk', 'Cukup', 'Baik', 'Sangat Baik'];
    document.getElementById('rating-text').textContent = `${currentRating}/5 - ${ratingLabels[currentRating]}`;
});
</script>
@endsection
