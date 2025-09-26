@extends('layouts.frontend')

@section('title', $gallery->title)

@push('seo')
    <x-seo-head 
        page-identifier="gallery-detail" 
        :title="$gallery->title . ' - ' . setting('site_name')"
        :description="$gallery->description ?: 'Lihat detail galeri ' . $gallery->title" />
@endpush

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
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

    /* Image loading */
    .gallery-image {
        transition: opacity 0.3s ease;
    }

    .gallery-image.loading {
        opacity: 0.7;
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }

    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>
@endpush

@section('content')
    <!-- Breadcrumb -->
    <section class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Beranda</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="{{ route('gallery.index') }}" class="hover:text-blue-600 transition-colors">Galeri</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="{{ route('gallery.category', $gallery->category) }}" class="hover:text-blue-600 transition-colors">{{ $gallery->category->name }}</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-900">{{ $gallery->title }}</span>
            </nav>
        </div>
    </section>

    <!-- Gallery Detail Section -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Media Display -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
                        @if($gallery->type === 'image')
                            <div class="relative">
                                @if($gallery->file_url)
                                    <!-- Debug: Image URL -->
                                    <!-- Image URL: {{ $gallery->file_url }} -->
                                    <img src="{{ $gallery->file_url }}" 
                                         alt="{{ $gallery->title }}"
                                         class="w-full h-auto max-h-96 object-contain bg-gray-50 gallery-image"
                                         onload="this.classList.remove('loading')"
                                         onerror="this.onerror=null; this.src=''; this.parentElement.innerHTML='<div class=\'w-full h-64 flex items-center justify-center bg-red-50 border-2 border-red-200\'><div class=\'text-center p-4\'><i class=\'fas fa-exclamation-triangle text-red-400 text-4xl mb-2\'></i><p class=\'text-sm text-red-600 font-medium\'>Gagal memuat gambar</p><p class=\'text-xs text-red-400 mt-1\'>{{ $gallery->file_url }}</p></div></div>'">
                                    
                                    <!-- Zoom Button -->
                                    <div class="absolute top-4 right-4">
                                        <button onclick="openLightbox('{{ $gallery->file_url }}', '{{ $gallery->title }}')"
                                           class="inline-flex items-center px-3 py-2 bg-black/60 text-white rounded-lg hover:bg-black/70 transition-all">
                                            <i class="fas fa-expand mr-2"></i>
                                            Perbesar
                                        </button>
                                    </div>
                                @else
                                    <div class="w-full h-64 flex items-center justify-center bg-gray-100">
                                        <div class="text-center">
                                            <i class="fas fa-image text-gray-400 text-6xl mb-3"></i>
                                            <p class="text-gray-600">Gambar tidak tersedia</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <!-- Video Display -->
                            <div class="relative"> 

                                @if($gallery->video_embed_url)
                                    <div class="aspect-video">
                                        <iframe width="100%" 
                                                height="100%" 
                                                src="{{ $gallery->video_embed_url }}" 
                                                title="YouTube video player"
                                                frameborder="0" 
                                                class="w-full h-full"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                referrerpolicy="strict-origin-when-cross-origin"
                                                allowfullscreen
                                                loading="lazy"
                                                onload="this.style.opacity='1'"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                style="opacity: 0; transition: opacity 0.3s;">
                                        </iframe>
                                        
                                        <!-- Fallback content (hidden by default) -->
                                        <div class="w-full h-full bg-gray-900 text-white flex items-center justify-center" style="display: none;">
                                            <div class="text-center p-8">
                                                <i class="fab fa-youtube text-red-500 text-6xl mb-4"></i>
                                                <h3 class="text-xl font-semibold mb-2">Video tidak dapat dimuat</h3>
                                                <p class="text-gray-300 mb-4">Video mungkin dibatasi untuk embedding atau sudah tidak tersedia</p>
                                                <div class="space-y-3">
                                                    <a href="{{ $gallery->video_url }}" 
                                                       target="_blank"
                                                       class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                                        <i class="fab fa-youtube mr-2"></i>
                                                        Tonton di YouTube
                                                    </a>
                                                    <br>
                                                    <button onclick="retryEmbed(this)" 
                                                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                                        <i class="fas fa-redo mr-2"></i>
                                                        Coba Lagi
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="w-full h-64 flex items-center justify-center bg-gray-900">
                                        <div class="text-center text-white">
                                            <i class="fas fa-video text-6xl mb-4"></i>
                                            <p class="text-lg">Video tidak dapat dimuat</p>
                                            @if($gallery->video_url)
                                                <p class="text-sm mb-4 opacity-75">URL: {{ $gallery->video_url }}</p>
                                                <a href="{{ $gallery->video_url }}" 
                                                   target="_blank"
                                                   class="inline-flex items-center mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                                    <i class="fas fa-external-link-alt mr-2"></i>
                                                    Lihat di Sumber Asli
                                                </a>
                                            @else
                                                <p class="text-sm opacity-75">Tidak ada URL video</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Gallery Info -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                        <div class="flex items-start justify-between mb-6">
                            <div class="flex-1">
                                <h1 class="text-3xl font-bold text-gray-900 mb-3">{{ $gallery->title }}</h1>
                                <div class="flex items-center flex-wrap gap-3 text-sm text-gray-600">
                                    <span class="flex items-center">
                                        <i class="fas fa-calendar mr-2"></i>
                                        {{ $gallery->created_at->format('d M Y') }}
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-{{ $gallery->type === 'image' ? 'image' : 'video' }} mr-2"></i>
                                        {{ ucfirst($gallery->type) }}
                                    </span>
                                    <a href="{{ route('gallery.category', $gallery->category) }}" 
                                       class="flex items-center px-3 py-1 rounded-lg text-xs font-medium border"
                                       style="background-color: {{ $gallery->category->color }}10; color: {{ $gallery->category->color }}; border-color: {{ $gallery->category->color }}30;">
                                        <i class="fas fa-folder mr-1"></i>
                                        {{ $gallery->category->name }}
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Share Buttons -->
                            <div class="flex items-center space-x-2">
                                <button onclick="shareToFacebook()" 
                                        class="p-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fab fa-facebook-f"></i>
                                </button>
                                <button onclick="shareToTwitter()" 
                                        class="p-2 bg-blue-400 text-white rounded-lg hover:bg-blue-500 transition-colors">
                                    <i class="fab fa-twitter"></i>
                                </button>
                                <button onclick="shareToWhatsApp()" 
                                        class="p-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                    <i class="fab fa-whatsapp"></i>
                                </button>
                                <button onclick="copyToClipboard()" 
                                        class="p-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                                    <i class="fas fa-link"></i>
                                </button>
                            </div>
                        </div>

                        @if($gallery->description)
                            <div class="prose max-w-none mb-6">
                                <p class="text-gray-700 leading-relaxed">{{ $gallery->description }}</p>
                            </div>
                        @endif

                        <!-- Image Metadata (for images only) -->
                        @if($gallery->type === 'image' && $gallery->metadata)
                            @php
                                // Handle both string and array metadata
                                if (is_string($gallery->metadata)) {
                                    $metadata = json_decode($gallery->metadata, true);
                                } else {
                                    $metadata = $gallery->metadata;
                                }
                            @endphp
                            @if($metadata && is_array($metadata))
                                <div class="border-t border-gray-200 pt-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi File</h3>
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                        @if(isset($metadata['width']) && isset($metadata['height']))
                                            <div>
                                                <div class="text-sm text-gray-600">Dimensi</div>
                                                <div class="font-medium">{{ $metadata['width'] }} x {{ $metadata['height'] }}</div>
                                            </div>
                                        @endif
                                        @if(isset($metadata['size']))
                                            <div>
                                                <div class="text-sm text-gray-600">Ukuran File</div>
                                                <div class="font-medium">{{ number_format($metadata['size'] / 1024, 2) }} KB</div>
                                            </div>
                                        @endif
                                        @if(isset($metadata['mime_type']))
                                            <div>
                                                <div class="text-sm text-gray-600">Format</div>
                                                <div class="font-medium">{{ strtoupper(str_replace('image/', '', $metadata['mime_type'])) }}</div>
                                            </div>
                                        @endif
                                        @if(isset($metadata['exif']) && isset($metadata['exif']['DateTime']))
                                            <div>
                                                <div class="text-sm text-gray-600">Diambil</div>
                                                <div class="font-medium">{{ date('d M Y', strtotime($metadata['exif']['DateTime'])) }}</div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- Navigation -->
                    <div class="flex justify-between items-center mt-8">
                        @if($previousGallery)
                            <a href="{{ route('gallery.show', $previousGallery) }}" 
                               class="flex items-center space-x-3 bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-all group">
                                <i class="fas fa-chevron-left text-gray-400 group-hover:text-blue-600 transition-colors"></i>
                                <div class="text-left">
                                    <div class="text-sm text-gray-600">Sebelumnya</div>
                                    <div class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors truncate max-w-xs">{{ $previousGallery->title }}</div>
                                </div>
                            </a>
                        @else
                            <div></div>
                        @endif

                        @if($nextGallery)
                            <a href="{{ route('gallery.show', $nextGallery) }}" 
                               class="flex items-center space-x-3 bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-all group">
                                <div class="text-right">
                                    <div class="text-sm text-gray-600">Selanjutnya</div>
                                    <div class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors truncate max-w-xs">{{ $nextGallery->title }}</div>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400 group-hover:text-blue-600 transition-colors"></i>
                            </a>
                        @else
                            <div></div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Category Info -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori</h3>
                        <a href="{{ route('gallery.category', $gallery->category) }}" 
                           class="flex items-center p-4 rounded-lg border-2 transition-all hover:shadow-md group"
                           style="border-color: {{ $gallery->category->color }}30; background-color: {{ $gallery->category->color }}05;">
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center mr-4"
                                 style="background-color: {{ $gallery->category->color }}15;">
                                <i class="fas fa-folder text-xl" style="color: {{ $gallery->category->color }};"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                                    {{ $gallery->category->name }}
                                </h4>
                                @if($gallery->category->description)
                                    <p class="text-sm text-gray-600 mt-1">{{ Str::limit($gallery->category->description, 60) }}</p>
                                @endif
                            </div>
                            <i class="fas fa-arrow-right text-gray-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all"></i>
                        </a>
                    </div>

                    <!-- Related Galleries -->
                    @if($relatedGalleries->count() > 0)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Galeri Terkait</h3>
                            <div class="space-y-4">
                                @foreach($relatedGalleries as $related)
                                    <a href="{{ route('gallery.show', $related) }}" 
                                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all group">
                                        <div class="w-16 h-16 rounded-lg overflow-hidden mr-4 bg-gray-100">
                                            @if($related->type === 'image' && $related->thumbnail_url)
                                                <img src="{{ $related->thumbnail_url }}" 
                                                     alt="{{ $related->title }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                                    <i class="fas fa-{{ $related->type === 'image' ? 'image' : 'video' }} text-gray-400"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-2">
                                                {{ $related->title }}
                                            </h4>
                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $related->created_at->format('d M Y') }}
                                            </p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                            
                            <div class="mt-6">
                                <a href="{{ route('gallery.category', $gallery->category) }}" 
                                   class="inline-flex items-center justify-center w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                    <i class="fas fa-th mr-2"></i>
                                    Lihat Semua dalam Kategori
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Navigation Actions -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="space-y-3">
                            <a href="{{ route('gallery.index') }}" 
                               class="w-full inline-flex items-center justify-center px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-images mr-2"></i>
                                Kembali ke Galeri
                            </a>
                            <a href="{{ route('gallery.category', $gallery->category) }}" 
                               class="w-full inline-flex items-center justify-center px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                                <i class="fas fa-folder mr-2"></i>
                                Kategori: {{ $gallery->category->name }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Custom Lightbox Implementation
    function openLightbox(src, title) {
        // Remove existing lightbox
        const existingLightbox = document.getElementById('customLightbox');
        if (existingLightbox) {
            existingLightbox.remove();
        }

        // Create lightbox HTML
        const lightboxHTML = `
            <div id="customLightbox" class="fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center z-50 opacity-0 transition-opacity duration-300">
                <!-- Close button -->
                <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white hover:text-gray-300 text-3xl z-10">
                    <i class="fas fa-times"></i>
                </button>
                
                <!-- Image container -->
                <div class="relative max-w-[90vw] max-h-[90vh] flex items-center justify-center p-4">
                    <img src="${src}" alt="${title}" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl">
                </div>
                
                <!-- Title -->
                ${title ? `<div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 text-white text-center bg-black bg-opacity-50 px-4 py-2 rounded-lg"><h3 class="text-lg font-medium">${title}</h3></div>` : ''}
            </div>
        `;

        // Add to DOM
        document.body.insertAdjacentHTML('beforeend', lightboxHTML);
        
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
        
        // Show with animation
        requestAnimationFrame(() => {
            const lightbox = document.getElementById('customLightbox');
            lightbox.classList.remove('opacity-0');
        });

        // Close on ESC key
        document.addEventListener('keydown', handleLightboxKeydown);
        
        // Close on backdrop click
        const lightbox = document.getElementById('customLightbox');
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });
    }

    function closeLightbox() {
        const lightbox = document.getElementById('customLightbox');
        if (lightbox) {
            lightbox.classList.add('opacity-0');
            setTimeout(() => {
                lightbox.remove();
                document.body.style.overflow = '';
                document.removeEventListener('keydown', handleLightboxKeydown);
            }, 300);
        }
    }

    function handleLightboxKeydown(e) {
        if (e.key === 'Escape') {
            closeLightbox();
        }
    }

    // Social Share Functions
    const pageUrl = '{{ url()->current() }}';
    const pageTitle = '{{ $gallery->title }}';
    
    function shareToFacebook() {
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(pageUrl)}`, '_blank', 'width=600,height=400');
    }
    
    function shareToTwitter() {
        window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(pageUrl)}&text=${encodeURIComponent(pageTitle)}`, '_blank', 'width=600,height=400');
    }
    
    function shareToWhatsApp() {
        window.open(`https://wa.me/?text=${encodeURIComponent(pageTitle + ' - ' + pageUrl)}`, '_blank');
    }
    
    function copyToClipboard() {
        navigator.clipboard.writeText(pageUrl).then(function() {
            // Enhanced toast notification
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all transform translate-y-full opacity-0';
            toast.innerHTML = '<i class="fas fa-check mr-2"></i>Link berhasil disalin!';
            document.body.appendChild(toast);
            
            // Show animation
            setTimeout(() => {
                toast.classList.remove('translate-y-full', 'opacity-0');
            }, 100);
            
            // Hide animation
            setTimeout(() => {
                toast.classList.add('translate-y-full', 'opacity-0');
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            }, 3000);
        }).catch(function() {
            // Fallback for older browsers
            alert('Link berhasil disalin!');
        });
    }

    // Video embed retry function
    function retryEmbed(button) {
        const container = button.closest('.aspect-video');
        const iframe = container.querySelector('iframe');
        const fallback = container.querySelector('div[style*="display: none"]');
        
        // Show loading state
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memuat...';
        button.disabled = true;
        
        // Hide fallback and show iframe again
        fallback.style.display = 'none';
        iframe.style.display = 'block';
        iframe.style.opacity = '0';
        
        // Reload iframe
        const originalSrc = iframe.src;
        iframe.src = '';
        
        setTimeout(() => {
            iframe.src = originalSrc;
            
            // Reset button after timeout
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-redo mr-2"></i>Coba Lagi';
                button.disabled = false;
            }, 3000);
        }, 500);
    }

    // Check if video loads successfully
    document.addEventListener('DOMContentLoaded', function() {
        const iframe = document.querySelector('iframe[src*="youtube.com/embed"]');
        if (iframe) {
            let loadTimeout = setTimeout(() => {
                // If iframe doesn't load in 10 seconds, show fallback
                iframe.style.display = 'none';
                const fallback = iframe.nextElementSibling;
                if (fallback) {
                    fallback.style.display = 'flex';
                }
            }, 10000);
            
            iframe.onload = function() {
                clearTimeout(loadTimeout);
                this.style.opacity = '1';
            };
        }
    });

    // Enhanced Page Loading and Animations
    document.addEventListener('DOMContentLoaded', function() {
        // Add loading class to all images initially
        const images = document.querySelectorAll('.gallery-image');
        images.forEach(img => {
            img.classList.add('loading');
        });

        // Scroll animations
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

        // Observe animated elements
        document.querySelectorAll('.bg-white').forEach((el, index) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
            observer.observe(el);
        });
    });

    // Console debug info
    console.log('Gallery Show Page Loaded - Custom Lightbox');
    console.log('Gallery ID: {{ $gallery->id }}');
    console.log('Gallery Type: {{ $gallery->type }}');
    @if($gallery->file_url)
        console.log('File URL: {{ $gallery->file_url }}');
    @endif
</script>
@endpush
