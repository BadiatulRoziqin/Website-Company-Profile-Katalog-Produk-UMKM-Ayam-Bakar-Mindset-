@extends('layouts.admin')

@section('title', 'Edit Profil UMKM')
@section('page-title', 'Edit Profil UMKM')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Edit Profil UMKM</h3>
                    <p class="text-sm text-gray-600">Perbarui informasi profil usaha Anda</p>
                </div>
                <a href="{{ route('admin.umkm-profile.index') }}" 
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
        <form method="POST" action="{{ route('admin.umkm-profile.update', $umkmProfile->id) }}" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h4>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Logo Upload -->
                    <div class="lg:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Logo UMKM</label>
                        <div class="flex flex-col items-center">
                            <!-- Current Logo Preview -->
                            <div class="mb-4">
                                @if($umkmProfile->logo)
                                    <img id="logo-preview" src="{{ asset('storage/' . $umkmProfile->logo) }}" 
                                         alt="Logo {{ $umkmProfile->name }}" 
                                         class="w-32 h-32 object-cover rounded-lg border border-gray-300">
                                @else
                                    <div id="logo-preview" class="w-32 h-32 bg-gray-200 rounded-lg flex items-center justify-center border border-gray-300">
                                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <!-- File Input -->
                            <input type="file" 
                                   id="logo" 
                                   name="logo" 
                                   accept="image/*"
                                   onchange="previewLogo(this)"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF hingga 2MB</p>
                        </div>
                    </div>

                    <!-- Basic Fields -->
                    <div class="lg:col-span-1 space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama UMKM/Usaha *</label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $umkmProfile->name) }}"
                                   required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon *</label>
                            <input type="text" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $umkmProfile->phone) }}"
                                   required 
                                   placeholder="Contoh: 08123456789"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $umkmProfile->email) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="whatsapp" class="block text-sm font-medium text-gray-700 mb-2">WhatsApp</label>
                            <input type="text" 
                                   id="whatsapp" 
                                   name="whatsapp" 
                                   value="{{ old('whatsapp', $umkmProfile->whatsapp) }}"
                                   placeholder="Contoh: 628123456789"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <div class="mt-6 space-y-4">
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Usaha *</label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="4"
                                  required 
                                  placeholder="Jelaskan tentang usaha Anda, jenis produk/layanan yang ditawarkan..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('description', $umkmProfile->description) }}</textarea>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat Usaha *</label>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3"
                                  required 
                                  placeholder="Alamat lengkap usaha Anda..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('address', $umkmProfile->address) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Vision, Mission, History -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Visi, Misi, dan Sejarah</h4>
                
                <div class="space-y-4">
                    <div>
                        <label for="vision" class="block text-sm font-medium text-gray-700 mb-2">Visi</label>
                        <textarea id="vision" 
                                  name="vision" 
                                  rows="3"
                                  placeholder="Visi atau tujuan jangka panjang usaha Anda..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('vision', $umkmProfile->vision) }}</textarea>
                    </div>

                    <div>
                        <label for="mission" class="block text-sm font-medium text-gray-700 mb-2">Misi</label>
                        <textarea id="mission" 
                                  name="mission" 
                                  rows="3"
                                  placeholder="Misi atau langkah untuk mencapai visi..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('mission', $umkmProfile->mission) }}</textarea>
                    </div>

                    <div>
                        <label for="history" class="block text-sm font-medium text-gray-700 mb-2">Sejarah</label>
                        <textarea id="history" 
                                  name="history" 
                                  rows="4"
                                  placeholder="Ceritakan sejarah berdirinya usaha Anda..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('history', $umkmProfile->history) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Social Media & Website -->
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Media Sosial & Website</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="website" class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                        <input type="url" 
                               id="website" 
                               name="website" 
                               value="{{ old('website', $umkmProfile->website) }}"
                               placeholder="https://www.example.com"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label for="instagram" class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
                        <input type="text" 
                               id="instagram" 
                               name="instagram" 
                               value="{{ old('instagram', $umkmProfile->instagram) }}"
                               placeholder="https://instagram.com/username atau @username"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label for="facebook" class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
                        <input type="text" 
                               id="facebook" 
                               name="facebook" 
                               value="{{ old('facebook', $umkmProfile->facebook) }}"
                               placeholder="https://facebook.com/page-name"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6">
                <a href="{{ route('admin.umkm-profile.index') }}" 
                   class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
                    Batal
                </a>
                <button type="submit" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewLogo(input) {
    const preview = document.getElementById('logo-preview');
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-32 h-32 object-cover rounded-lg border border-gray-300">`;
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
