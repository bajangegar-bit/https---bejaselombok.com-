@extends('layouts.admin')

@section('title', 'Detail Galeri')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Galeri</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $gallery->title }}</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('admin.galleries.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-gray-700 transition duration-150 ease-in-out">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
            <a href="{{ route('admin.galleries.edit', $gallery) }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-blue-700 transition duration-150 ease-in-out">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <a href="{{ route('gallery.show', $gallery) }}" target="_blank"
               class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-green-700 transition duration-150 ease-in-out">
                <i class="fas fa-external-link-alt mr-2"></i>
                Lihat di Frontend
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Media Display -->
        <div class="bg-white shadow-sm border border-gray-200 rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-{{ $gallery->type === 'image' ? 'image' : 'video' }} mr-2"></i>
                    Media {{ ucfirst($gallery->type) }}
                </h3>
            </div>
            <div class="p-0">
                @if($gallery->type === 'image')
                    @if($gallery->file_url)
                        <div class="bg-gray-50 flex items-center justify-center min-h-96">
                            <img src="{{ $gallery->file_url }}" 
                                 alt="{{ $gallery->title }}"
                                 class="max-h-96 max-w-full object-contain cursor-pointer hover:scale-105 transition-transform duration-200"
                                 onclick="openImageModal('{{ $gallery->file_url }}', '{{ $gallery->title }}')">
                        </div>
                    @else
                        <div class="bg-gray-100 flex items-center justify-center min-h-64 py-12">
                            <div class="text-center">
                                <i class="fas fa-image text-gray-400 text-6xl mb-4"></i>
                                <p class="text-gray-600">Gambar tidak tersedia</p>
                            </div>
                        </div>
                    @endif
                @else
                    @if($gallery->video_embed_url)
                        <div class="relative w-full" style="aspect-ratio: 16/9;">
                            <iframe src="{{ $gallery->video_embed_url }}" 
                                    title="YouTube video player"
                                    frameborder="0"
                                    class="absolute inset-0 w-full h-full"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen></iframe>
                        </div>
                    @else
                        <div class="bg-gray-900 flex items-center justify-center min-h-64 py-12">
                            <div class="text-center text-white">
                                <i class="fas fa-video text-6xl mb-4"></i>
                                <p class="text-lg mb-4">Video tidak dapat dimuat</p>
                                @if($gallery->video_url)
                                    <a href="{{ $gallery->video_url }}" target="_blank" 
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-external-link-alt mr-2"></i>
                                        Lihat Video Asli
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <!-- Gallery Information -->
        <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-info-circle mr-2"></i>
                    Informasi Galeri
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Judul</label>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $gallery->title }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Kategori</label>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white"
                                  style="background-color: {{ $gallery->category->color }};">
                                <i class="fas fa-folder mr-1"></i>
                                {{ $gallery->category->name }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($gallery->description)
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-500">Deskripsi</label>
                        <div class="mt-1 p-4 bg-gray-50 rounded-lg">
                            <p class="text-gray-900">{{ $gallery->description }}</p>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Tipe</label>
                        <p class="mt-1 flex items-center text-gray-900">
                            <i class="fas fa-{{ $gallery->type === 'image' ? 'image' : 'video' }} mr-2"></i>
                            {{ ucfirst($gallery->type) }}
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Status</label>
                        <p class="mt-1">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $gallery->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $gallery->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Featured</label>
                        <p class="mt-1">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $gallery->is_featured ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $gallery->is_featured ? 'Ya' : 'Tidak' }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Urutan</label>
                        <p class="mt-1 text-gray-900">{{ $gallery->sort_order ?? 0 }}</p>
                    </div>
                </div>

                @if($gallery->photographer || $gallery->taken_at)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 pt-6 border-t border-gray-200">
                        @if($gallery->photographer)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Fotografer</label>
                                <p class="mt-1 text-gray-900">{{ $gallery->photographer }}</p>
                            </div>
                        @endif
                        @if($gallery->taken_at)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Tanggal Diambil</label>
                                <p class="mt-1 text-gray-900">{{ $gallery->taken_at->format('d M Y') }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 pt-6 border-t border-gray-200">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Dibuat</label>
                        <p class="mt-1 text-gray-900">{{ $gallery->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Diperbarui</label>
                        <p class="mt-1 text-gray-900">{{ $gallery->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Technical Details -->
        @if($gallery->metadata && is_array($gallery->metadata))
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-cogs mr-2"></i>
                        Detail Teknis
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @if(isset($gallery->metadata['width']) && isset($gallery->metadata['height']))
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Dimensi</label>
                                <p class="mt-1 text-gray-900">{{ $gallery->metadata['width'] }} x {{ $gallery->metadata['height'] }} px</p>
                            </div>
                        @endif
                        @if(isset($gallery->metadata['file_size']))
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Ukuran File</label>
                                <p class="mt-1 text-gray-900">{{ number_format($gallery->metadata['file_size'] / 1024, 2) }} KB</p>
                            </div>
                        @endif
                        @if(isset($gallery->metadata['mime_type']))
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Format</label>
                                <p class="mt-1 text-gray-900">{{ strtoupper(str_replace(['image/', 'video/'], '', $gallery->metadata['mime_type'])) }}</p>
                            </div>
                        @endif
                        @if(isset($gallery->metadata['video_platform']))
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Platform Video</label>
                                <p class="mt-1 text-gray-900">{{ ucfirst($gallery->metadata['video_platform']) }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Quick Actions -->
        <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-bolt mr-2"></i>
                    Aksi Cepat
                </h3>
            </div>
            <div class="p-6 space-y-3">
                <a href="{{ route('admin.galleries.edit', $gallery) }}" 
                   class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-blue-700 transition duration-150 ease-in-out">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Galeri
                </a>
                <a href="{{ route('gallery.show', $gallery) }}" target="_blank"
                   class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-green-700 transition duration-150 ease-in-out">
                    <i class="fas fa-external-link-alt mr-2"></i>
                    Lihat di Frontend
                </a>
                <a href="{{ route('admin.galleries.index') }}" 
                   class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-gray-700 transition duration-150 ease-in-out">
                    <i class="fas fa-list mr-2"></i>
                    Daftar Galeri
                </a>
                <a href="{{ route('admin.gallery-categories.index') }}" 
                   class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md font-medium text-sm text-gray-700 bg-white hover:bg-gray-50 transition duration-150 ease-in-out">
                    <i class="fas fa-folder mr-2"></i>
                    Kelola Kategori
                </a>
            </div>
        </div>

        <!-- Category Info -->
        <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-folder mr-2"></i>
                    Kategori
                </h3>
            </div>
            <div class="p-6">
                <div class="text-center">
                    <div class="mb-4">
                        <i class="fas fa-folder text-4xl" style="color: {{ $gallery->category->color }};"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-900">{{ $gallery->category->name }}</h4>
                    @if($gallery->category->description)
                        <p class="text-sm text-gray-600 mt-2">{{ $gallery->category->description }}</p>
                    @endif
                    <div class="mt-4">
                        <a href="{{ route('admin.gallery-categories.show', $gallery->category) }}" 
                           class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                            <i class="fas fa-eye mr-2"></i>
                            Lihat Kategori
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- File Info -->
        @if($gallery->type === 'image' && $gallery->file_path)
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-file mr-2"></i>
                        Informasi File
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Path File</label>
                            <div class="mt-1 p-2 bg-gray-100 rounded text-sm font-mono break-all">{{ $gallery->file_path }}</div>
                        </div>
                        @if($gallery->thumbnail_path)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Thumbnail</label>
                                <div class="mt-1 p-2 bg-gray-100 rounded text-sm font-mono break-all">{{ $gallery->thumbnail_path }}</div>
                            </div>
                        @endif
                        <div class="pt-3">
                            <a href="{{ $gallery->file_url }}" target="_blank" 
                               class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-blue-700">
                                <i class="fas fa-download mr-2"></i>
                                Download File
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Video Info -->
        @if($gallery->type === 'video' && $gallery->video_url)
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-video mr-2"></i>
                        Informasi Video
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">URL Video</label>
                            <div class="mt-1 p-2 bg-gray-100 rounded text-sm font-mono break-all">{{ $gallery->video_url }}</div>
                        </div>
                        @if($gallery->video_embed_url)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Embed URL</label>
                                <div class="mt-1 p-2 bg-gray-100 rounded text-sm font-mono break-all">{{ $gallery->video_embed_url }}</div>
                            </div>
                        @endif
                        <div class="pt-3">
                            <a href="{{ $gallery->video_url }}" target="_blank" 
                               class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-blue-700">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Buka Video
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 hidden">
    <div class="max-w-7xl max-h-full p-4">
        <div class="relative">
            <button onclick="closeImageModal()" 
                    class="absolute top-4 right-4 text-white hover:text-gray-300 text-2xl z-10 bg-black bg-opacity-50 rounded-full w-10 h-10 flex items-center justify-center">
                <i class="fas fa-times"></i>
            </button>
            <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain">
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openImageModal(src, title) {
    document.getElementById('modalImage').src = src;
    document.getElementById('modalImage').alt = title;
    document.getElementById('imageModal').classList.remove('hidden');
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});

// Close modal on backdrop click
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});
</script>
@endpush
