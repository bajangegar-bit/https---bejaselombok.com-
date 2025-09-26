@extends('layouts.admin')

@section('title', 'Edit Galeri')

@section('content')
    <div class="mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.galleries.index') }}"
               class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700 mr-3">
                <i class="fas fa-arrow-left mr-1"></i>
                Kembali
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Galeri</h1>
                <p class="mt-1 text-sm text-gray-600">Ubah informasi galeri</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Judul -->
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Judul <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" 
                           value="{{ old('title', $gallery->title) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror"
                           placeholder="Masukkan judul galeri"
                           required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label for="gallery_category_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select id="gallery_category_id" name="gallery_category_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('gallery_category_id') border-red-500 @enderror"
                            required>
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" 
                                    {{ old('gallery_category_id', $gallery->gallery_category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('gallery_category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tipe -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                        Tipe <span class="text-red-500">*</span>
                    </label>
                    <select id="type" name="type" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('type') border-red-500 @enderror"
                            required>
                        <option value="">Pilih tipe</option>
                        <option value="image" {{ old('type', $gallery->type) === 'image' ? 'selected' : '' }}>Gambar</option>
                        <option value="video" {{ old('type', $gallery->type) === 'video' ? 'selected' : '' }}>Video</option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current File/Video -->
                @if($gallery->type === 'image' && $gallery->file_url)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Saat Ini</label>
                        <div class="flex items-start space-x-4">
                            <img src="{{ $gallery->file_url }}" alt="{{ $gallery->title }}" class="w-32 h-32 object-cover rounded-lg">
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">{{ basename($gallery->file_path) }}</p>
                                <p class="text-xs text-gray-500 mt-1">Upload gambar baru untuk mengganti</p>
                            </div>
                        </div>
                    </div>
                @elseif($gallery->type === 'video' && $gallery->video_url)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Video Saat Ini</label>
                        <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden max-w-md">
                            @if($gallery->video_embed_url)
                                <iframe src="{{ $gallery->video_embed_url }}" 
                                        title="YouTube video player"
                                        frameborder="0" 
                                        class="w-full h-full"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin"
                                        allowfullscreen></iframe>
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <div class="text-center">
                                        <i class="fas fa-video text-gray-400 text-3xl mb-2"></i>
                                        <p class="text-sm text-gray-500">{{ $gallery->video_url }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Upload File (untuk gambar) -->
                <div id="image-upload" class="md:col-span-2" style="display: none;">
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-2">
                        Upload Gambar {{ $gallery->type === 'image' ? '(opsional - kosongkan jika tidak ingin mengubah)' : '*' }}
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition-colors duration-200">
                        <div class="space-y-1 text-center">
                            <div id="file-preview" class="hidden">
                                <img id="preview-image" src="" alt="Preview" class="mx-auto h-32 w-32 object-cover rounded-lg mb-4">
                            </div>
                            <svg id="upload-icon" class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    <span>Upload file</span>
                                    <input id="file" name="file" type="file" class="sr-only" accept="image/*">
                                </label>
                                <p class="pl-1">atau drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                        </div>
                    </div>
                    @error('file')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- URL Video (untuk video) -->
                <div id="video-url" class="md:col-span-2" style="display: none;">
                    <label for="video_url" class="block text-sm font-medium text-gray-700 mb-2">
                        URL Video <span class="text-red-500">*</span>
                    </label>
                    <input type="url" id="video_url" name="video_url" 
                           value="{{ old('video_url', $gallery->video_url) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('video_url') border-red-500 @enderror"
                           placeholder="https://www.youtube.com/watch?v=...">
                    @error('video_url')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Mendukung YouTube, Vimeo, dan platform video lainnya</p>
                    
                    <div id="video-preview" class="hidden mt-4">
                        <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden">
                            <iframe id="preview-frame" src="" frameborder="0" class="w-full h-full" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>

                <!-- Urutan -->
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">
                        Urutan Tampil
                    </label>
                    <input type="number" id="sort_order" name="sort_order" 
                           value="{{ old('sort_order', $gallery->sort_order) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('sort_order') border-red-500 @enderror"
                           placeholder="0"
                           min="0">
                    @error('sort_order')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Angka lebih kecil akan tampil lebih dulu</p>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <div class="flex items-center">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                               {{ old('is_active', $gallery->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">
                            Status Aktif
                        </label>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Hanya galeri aktif yang akan ditampilkan di website</p>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="mt-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi
                </label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                          placeholder="Deskripsi galeri (opsional)">{{ old('description', $gallery->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between">
            <a href="{{ route('admin.galleries.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-medium text-sm text-gray-700 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-150 ease-in-out">
                <i class="fas fa-times mr-2"></i>
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                <i class="fas fa-save mr-2"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const typeSelect = document.getElementById('type');
                const imageUpload = document.getElementById('image-upload');
                const videoUrl = document.getElementById('video-url');
                const fileInput = document.getElementById('file');
                const videoUrlInput = document.getElementById('video_url');
                const previewImage = document.getElementById('preview-image');
                const filePreview = document.getElementById('file-preview');
                const uploadIcon = document.getElementById('upload-icon');
                const videoPreview = document.getElementById('video-preview');
                const previewFrame = document.getElementById('preview-frame');

                // Handle type change
                typeSelect.addEventListener('change', function() {
                    const type = this.value;
                    
                    if (type === 'image') {
                        imageUpload.style.display = 'block';
                        videoUrl.style.display = 'none';
                        videoUrlInput.removeAttribute('required');
                    } else if (type === 'video') {
                        imageUpload.style.display = 'none';
                        videoUrl.style.display = 'block';
                        videoUrlInput.setAttribute('required', 'required');
                    } else {
                        imageUpload.style.display = 'none';
                        videoUrl.style.display = 'none';
                        videoUrlInput.removeAttribute('required');
                    }
                });

                // Handle file preview
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            previewImage.src = e.target.result;
                            filePreview.classList.remove('hidden');
                            uploadIcon.classList.add('hidden');
                        };
                        reader.readAsDataURL(file);
                    }
                });

                // Handle video URL preview
                videoUrlInput.addEventListener('input', function() {
                    const url = this.value;
                    if (url) {
                        // Convert YouTube URL to embed
                        let embedUrl = '';
                        const youtubeMatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/);
                        const vimeoMatch = url.match(/vimeo\.com\/([0-9]+)/);
                        
                        if (youtubeMatch) {
                            embedUrl = `https://www.youtube.com/embed/${youtubeMatch[1]}`;
                        } else if (vimeoMatch) {
                            embedUrl = `https://player.vimeo.com/video/${vimeoMatch[1]}`;
                        }
                        
                        if (embedUrl) {
                            previewFrame.src = embedUrl;
                            videoPreview.classList.remove('hidden');
                        } else {
                            videoPreview.classList.add('hidden');
                        }
                    } else {
                        videoPreview.classList.add('hidden');
                    }
                });

                // Trigger change event if type is already selected
                if (typeSelect.value) {
                    typeSelect.dispatchEvent(new Event('change'));
                }
            });
        </script>
    @endpush
@endsection
