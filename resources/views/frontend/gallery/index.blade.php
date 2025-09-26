@extends('layouts.frontend')

@section('title', 'Galeri')

@push('seo')
    <x-seo-head 
        page-identifier="gallery" 
        :title="page_title('gallery', 'Galeri - ' . setting('site_name'))"
        :description="page_description('gallery', 'Lihat koleksi foto dan video terbaru kami yang menampilkan perjalanan dan pencapaian perusahaan.')" />
@endpush

@push('styles')
<style>
    .gallery-grid-animation {
        animation: fadeInUp 0.6s ease-out;
    }
    
    .gallery-grid-animation:nth-child(1) { animation-delay: 0.1s; }
    .gallery-grid-animation:nth-child(2) { animation-delay: 0.2s; }
    .gallery-grid-animation:nth-child(3) { animation-delay: 0.3s; }
    .gallery-grid-animation:nth-child(4) { animation-delay: 0.4s; }
    .gallery-grid-animation:nth-child(5) { animation-delay: 0.5s; }
    .gallery-grid-animation:nth-child(6) { animation-delay: 0.6s; }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Fix for image loading */
    .gallery-item-image {
        background-color: #f3f4f6;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .gallery-item-image img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
        width: 100%;
        height: 100%;
    }
    
    /* Loading state */
    .image-loading {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }
    
    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* Custom lightbox styles */
    .custom-lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }

    .custom-lightbox.active {
        display: flex;
    }

    .lightbox-content {
        max-width: 90%;
        max-height: 90%;
        position: relative;
    }

    .lightbox-content img {
        width: 100%;
        height: auto;
        max-height: 90vh;
        object-fit: contain;
    }

    .lightbox-close {
        position: absolute;
        top: -40px;
        right: 0;
        color: white;
        font-size: 30px;
        cursor: pointer;
        background: rgba(0, 0, 0, 0.5);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endpush

@section('content')
    <!-- Page Header -->
    <x-hero page-identifier="gallery" fallback-title="Galeri Kami"
        fallback-subtitle="Jelajahi koleksi foto dan video yang menampilkan perjalanan dan pencapaian kami" />

    <!-- Statistics Section -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-images text-blue-600 text-xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 mb-1">{{ $totalGalleries }}</div>
                    <div class="text-gray-600">Total Media</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-image text-green-600 text-xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 mb-1">{{ $totalImages }}</div>
                    <div class="text-gray-600">Foto</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-video text-purple-600 text-xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 mb-1">{{ $totalVideos }}</div>
                    <div class="text-gray-600">Video</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
                <form method="GET" action="{{ route('gallery.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari Galeri</label>
                        <input type="text" id="search" name="search" value="{{ $searchTerm }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Cari galeri...">
                    </div>
                    
                    <!-- Category Filter -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select id="category" name="category" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="all" {{ $selectedCategory === 'all' || !$selectedCategory ? 'selected' : '' }}>Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $selectedCategory == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->galleries_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Type Filter -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
                        <select id="type" name="type" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="all" {{ $selectedType === 'all' || !$selectedType ? 'selected' : '' }}>Semua Tipe</option>
                            <option value="image" {{ $selectedType === 'image' ? 'selected' : '' }}>Foto</option>
                            <option value="video" {{ $selectedType === 'video' ? 'selected' : '' }}>Video</option>
                        </select>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="flex items-end">
                        <button type="submit" 
                                class="w-full bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            <i class="fas fa-search mr-2"></i>
                            Filter
                        </button>
                    </div>
                </form>
            </div>
            @if($galleries->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($galleries as $index => $gallery)
                        <div class="group relative bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300 gallery-grid-animation">
                            <div class="aspect-square relative overflow-hidden bg-gray-100 gallery-item-image">
                                @if($gallery->type === 'image')
                                    @if($gallery->file_url)
                                        <!-- Debug: Show URL in comment for troubleshooting -->
                                        <!-- Image URL: {{ $gallery->file_url }} -->
                                        <img src="{{ $gallery->file_url }}" 
                                             alt="{{ $gallery->title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                             loading="lazy"
                                             onload="this.style.opacity='1'"
                                             onerror="this.closest('.gallery-item-image').innerHTML='<div class=\'w-full h-full flex items-center justify-center bg-gray-200\'><div class=\'text-center\'><i class=\'fas fa-exclamation-triangle text-red-400 text-3xl mb-2\'></i><p class=\'text-sm text-gray-500\'>Gagal memuat gambar</p><p class=\'text-xs text-gray-400 mt-1\'>{{ $gallery->file_url }}</p></div></div>'"
                                             style="opacity: 0; transition: opacity 0.3s;">
                                        
                                        <!-- Image Overlay -->
                                        <div class="absolute inset-0 bg-opacity-0 group-hover:bg-opacity-60 transition-all duration-300 flex items-center justify-center">
                                            <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex space-x-2">
                                                <button onclick="openLightbox('{{ $gallery->file_url }}', '{{ $gallery->title }}')" 
                                                   class="inline-flex items-center px-3 py-2 bg-white text-gray-900 rounded-lg text-sm font-medium hover:bg-gray-100">
                                                    <i class="fas fa-expand mr-2"></i>
                                                    Perbesar
                                                </button>
                                                <a href="{{ route('gallery.show', $gallery) }}"
                                                   class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                                                    <i class="fas fa-eye mr-2"></i>
                                                    Detail
                                                </a>
                                            </div>
                                        </div>
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                            <div class="text-center">
                                                <i class="fas fa-image text-gray-400 text-4xl mb-2"></i>
                                                <p class="text-sm text-gray-500">Gambar tidak tersedia</p>
                                                <!-- Debug: Show file path -->
                                                <p class="text-xs text-gray-400">{{ $gallery->file_path ?? 'No file path' }}</p>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <!-- Video Thumbnail -->
                                    <div class="w-full h-full bg-gray-900 flex items-center justify-center relative">
                                        @if($gallery->video_thumbnail)
                                            <img src="{{ $gallery->video_thumbnail }}" 
                                                 alt="{{ $gallery->title }}"
                                                 class="w-full h-full object-cover"
                                                 onload="this.style.opacity='1'"
                                                 style="opacity: 0; transition: opacity 0.3s;">
                                        @elseif($gallery->thumbnail_url)
                                            <img src="{{ $gallery->thumbnail_url }}" 
                                                 alt="{{ $gallery->title }}"
                                                 class="w-full h-full object-cover"
                                                 onload="this.style.opacity='1'"
                                                 style="opacity: 0; transition: opacity 0.3s;">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-gray-800">
                                                <i class="fas fa-video text-gray-400 text-4xl"></i>
                                            </div>
                                        @endif
                                        
                                        <!-- Play Button Overlay -->
                                        <div class="absolute inset-0 bg-opacity-30 flex items-center justify-center">
                                            <div class="w-16 h-16 bg-white bg-opacity-90 rounded-full flex items-center justify-center">
                                                <i class="fas fa-play text-gray-800 text-xl ml-1"></i>
                                            </div>
                                        </div>
                                        
                                        <!-- Video Overlay -->
                                        <div class="absolute inset-0 bg-opacity-0 group-hover:bg-opacity-70 transition-all duration-300 flex items-center justify-center">
                                            <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                <a href="{{ route('gallery.show', $gallery) }}"
                                                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                                                    <i class="fas fa-play mr-2"></i>
                                                    Putar Video
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                <!-- Type Badge -->
                                <div class="absolute top-3 left-3">
                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium {{ $gallery->type === 'image' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800' }}">
                                        <i class="fas fa-{{ $gallery->type === 'image' ? 'image' : 'video' }} mr-1"></i>
                                        {{ ucfirst($gallery->type) }}
                                    </span>
                                </div>
                                
                                <!-- Category Badge -->
                                <div class="absolute top-3 right-3">
                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-white/90 text-gray-800">
                                        {{ $gallery->category->name }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Content -->
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    {{ $gallery->title }}
                                </h3>
                                @if($gallery->description)
                                    <p class="text-sm text-gray-600 line-clamp-2 mb-3">{{ $gallery->description }}</p>
                                @endif
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span class="flex items-center">
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ $gallery->created_at->format('d M Y') }}
                                    </span>
                                    <a href="{{ route('gallery.show', $gallery) }}" 
                                       class="text-blue-600 hover:text-blue-700 font-medium">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                @if($galleries->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $galleries->links() }}
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-6">
                        <i class="fas fa-images text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak ada galeri ditemukan</h3>
                    <p class="text-gray-600 mb-6">Coba ubah filter atau kata kunci pencarian Anda</p>
                    <a href="{{ route('gallery.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-refresh mr-2"></i>
                        Reset Filter
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Categories Section -->
    @if($categories->count() > 0)
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        Jelajahi <span class="text-blue-600">Kategori</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Temukan galeri berdasarkan kategori yang Anda minati
                    </p>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($categories as $category)
                        <a href="{{ route('gallery.category', $category) }}" 
                           class="group bg-white rounded-xl p-6 text-center shadow-sm border border-gray-200 hover:shadow-md transition-all duration-300">
                            <div class="w-12 h-12 rounded-full mx-auto mb-4 flex items-center justify-center"
                                 style="background-color: {{ $category->color }}20;">
                                <i class="fas fa-folder text-xl" style="color: {{ $category->color }};"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">{{ $category->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $category->galleries_count }} item</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Custom Lightbox -->
    <div id="customLightbox" class="custom-lightbox">
        <div class="lightbox-content">
            <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
            <img id="lightboxImage" src="" alt="">
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Enhanced scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe gallery items for animation
            document.querySelectorAll('.gallery-grid-animation').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                observer.observe(el);
            });

            // Handle image loading and error states
            document.querySelectorAll('.gallery-item-image img').forEach(img => {
                const container = img.closest('.gallery-item-image');
                
                // Add loading state
                if (!img.complete) {
                    container.classList.add('image-loading');
                }
                
                img.addEventListener('load', function() {
                    container.classList.remove('image-loading');
                    this.style.opacity = '1';
                });
                
                img.addEventListener('error', function() {
                    console.error('Failed to load image:', this.src);
                    container.classList.remove('image-loading');
                    
                    // Show error state with URL for debugging
                    container.innerHTML = `
                        <div class="w-full h-full flex items-center justify-center bg-red-50 border-2 border-red-200">
                            <div class="text-center p-4">
                                <i class="fas fa-exclamation-triangle text-red-400 text-3xl mb-2"></i>
                                <p class="text-sm text-red-600 font-medium mb-1">Gagal memuat gambar</p>
                                <p class="text-xs text-red-400 break-all">${this.src}</p>
                                <button onclick="location.reload()" class="mt-2 px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600">
                                    Muat Ulang
                                </button>
                            </div>
                        </div>
                    `;
                });

                // If image is already loaded
                if (img.complete && img.naturalHeight !== 0) {
                    container.classList.remove('image-loading');
                    img.style.opacity = '1';
                }
            });

            // Debug: Log all gallery items for troubleshooting
            console.log('Gallery items loaded:', document.querySelectorAll('.gallery-grid-animation').length);
            
            // Check for any broken images on page load
            setTimeout(() => {
                document.querySelectorAll('.gallery-item-image img').forEach(img => {
                    if (img.naturalHeight === 0 && img.complete) {
                        console.warn('Broken image detected:', img.src);
                        img.dispatchEvent(new Event('error'));
                    }
                });
            }, 2000);
        });

        // Custom lightbox functions
        function openLightbox(imageUrl, title) {
            const lightbox = document.getElementById('customLightbox');
            const lightboxImage = document.getElementById('lightboxImage');
            
            lightboxImage.src = imageUrl;
            lightboxImage.alt = title;
            lightbox.classList.add('active');
            
            // Prevent body scroll
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            const lightbox = document.getElementById('customLightbox');
            lightbox.classList.remove('active');
            
            // Restore body scroll
            document.body.style.overflow = 'auto';
        }

        // Close lightbox when clicking outside the image
        document.addEventListener('click', function(e) {
            const lightbox = document.getElementById('customLightbox');
            if (e.target === lightbox) {
                closeLightbox();
            }
        });

        // Close lightbox with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });
    </script>
@endpush
