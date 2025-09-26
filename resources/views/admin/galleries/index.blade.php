@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Galeri</h1>
                <p class="mt-1 text-sm text-gray-600">Kelola foto dan video untuk galeri website</p>
            </div>
            <div class="mt-4 sm:mt-0 flex space-x-3">
                <a href="{{ route('admin.gallery-categories.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition duration-150 ease-in-out">
                    <i class="fas fa-folder mr-2"></i>
                    Kelola Kategori
                </a>
                <a href="{{ route('admin.galleries.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Item
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white overflow-hidden shadow-sm border border-gray-200 rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-8 w-8 bg-blue-500 rounded-md">
                            <i class="fas fa-images text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Item</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['total'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm border border-gray-200 rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-8 w-8 bg-green-500 rounded-md">
                            <i class="fas fa-image text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Foto</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['images'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm border border-gray-200 rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-8 w-8 bg-red-500 rounded-md">
                            <i class="fas fa-video text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Video</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['videos'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm border border-gray-200 rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-8 w-8 bg-yellow-500 rounded-md">
                            <i class="fas fa-star text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Featured</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['featured'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-4 mb-6">
        <form method="GET" action="{{ route('admin.galleries.index') }}" class="flex flex-wrap items-center gap-4">
            <!-- Search -->
            <div class="flex-1 min-w-64">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Cari galeri..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Category Filter -->
            <div class="min-w-48">
                <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Type Filter -->
            <div class="min-w-32">
                <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua Tipe</option>
                    <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>Foto</option>
                    <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>Video</option>
                </select>
            </div>

            <!-- Filter Button -->
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-150 ease-in-out">
                <i class="fas fa-search mr-1"></i>
                Filter
            </button>

            <!-- Reset Button -->
            @if(request()->anyFilled(['search', 'category_id', 'type']))
                <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition duration-150 ease-in-out">
                    <i class="fas fa-times mr-1"></i>
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Gallery Grid -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
        @if($galleries->count() > 0)
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($galleries as $gallery)
                        <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200 hover:shadow-md transition-shadow duration-200">
                            <!-- Media Preview -->
                            <div class="aspect-w-16 aspect-h-12 bg-gray-200 relative">
                                @if($gallery->type === 'image' && $gallery->file_url)
                                    <img src="{{ $gallery->file_url }}" 
                                         alt="{{ $gallery->title }}"
                                         class="w-full h-48 object-cover">
                                @elseif($gallery->type === 'video')
                                    <div class="w-full h-48 bg-gray-800 flex items-center justify-center relative">
                                        @if($gallery->video_thumbnail)
                                            <img src="{{ $gallery->video_thumbnail }}" 
                                                 alt="{{ $gallery->title }}"
                                                 class="w-full h-full object-cover">
                                        @endif
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <div class="bg-black bg-opacity-50 rounded-full p-3">
                                                <i class="fas fa-play text-white text-xl"></i>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="w-full h-48 bg-gray-300 flex items-center justify-center">
                                        <i class="fas fa-image text-gray-500 text-3xl"></i>
                                    </div>
                                @endif
                                
                                <!-- Type Badge -->
                                <div class="absolute top-2 left-2">
                                    @if($gallery->type === 'image')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-image mr-1"></i>
                                            Foto
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-video mr-1"></i>
                                            Video
                                        </span>
                                    @endif
                                </div>

                                <!-- Featured Badge -->
                                @if($gallery->is_featured)
                                    <div class="absolute top-2 right-2">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-star mr-1"></i>
                                            Featured
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="p-4">
                                <div class="flex items-center mb-2">
                                    <div class="flex-shrink-0 h-3 w-3 rounded-full mr-2" 
                                         style="background-color: {{ $gallery->category->color }}"></div>
                                    <span class="text-xs text-gray-500">{{ $gallery->category->name }}</span>
                                </div>
                                
                                <h3 class="font-medium text-gray-900 mb-1 line-clamp-2">{{ $gallery->title }}</h3>
                                
                                @if($gallery->description)
                                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $gallery->description }}</p>
                                @endif

                                <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                                    <span>{{ $gallery->created_at->format('d M Y') }}</span>
                                    @if(!$gallery->is_active)
                                        <span class="text-red-500">Draft</span>
                                    @endif
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center justify-between">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.galleries.show', $gallery) }}"
                                           class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded hover:bg-blue-200 transition duration-150 ease-in-out">
                                            <i class="fas fa-eye mr-1"></i>
                                            Detail
                                        </a>
                                        <a href="{{ route('admin.galleries.edit', $gallery) }}"
                                           class="inline-flex items-center px-2 py-1 bg-amber-100 text-amber-700 text-xs rounded hover:bg-amber-200 transition duration-150 ease-in-out">
                                            <i class="fas fa-edit mr-1"></i>
                                            Edit
                                        </a>
                                    </div>
                                    
                                    <button type="button"
                                            onclick="openDeleteModal({{ $gallery->id }}, '{{ addslashes($gallery->title) }}')"
                                            class="inline-flex items-center px-2 py-1 bg-red-100 text-red-700 text-xs rounded hover:bg-red-200 transition duration-150 ease-in-out">
                                        <i class="fas fa-trash mr-1"></i>
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($galleries->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $galleries->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <div class="py-12">
                <div class="flex flex-col items-center">
                    <i class="fas fa-images text-gray-300 text-5xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada item galeri</h3>
                    @if(request()->anyFilled(['search', 'category_id', 'type']))
                        <p class="text-gray-500 mb-4">Tidak ada item yang sesuai dengan filter</p>
                        <a href="{{ route('admin.galleries.index') }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-gray-700">
                            <i class="fas fa-times mr-2"></i>
                            Reset Filter
                        </a>
                    @else
                        <p class="text-gray-500 mb-4">Tambahkan foto atau video pertama Anda</p>
                        <a href="{{ route('admin.galleries.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Item
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Delete Modal -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden" style="background-color: rgba(0, 0, 0, 0.5);">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-lg font-medium text-gray-900">Hapus Item Galeri</h3>
                        </div>
                    </div>
                    <div class="mb-6">
                        <p class="text-sm text-gray-500" id="deleteMessage">
                            Apakah Anda yakin ingin menghapus item ini?
                        </p>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeDeleteModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            Batal
                        </button>
                        <form id="deleteForm" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function openDeleteModal(id, title) {
                const modal = document.getElementById('deleteModal');
                const form = document.getElementById('deleteForm');
                const message = document.getElementById('deleteMessage');

                form.action = `/admin/galleries/${id}`;
                message.textContent = `Apakah Anda yakin ingin menghapus "${title}"?`;

                modal.classList.remove('hidden');
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }

            function closeDeleteModal() {
                const modal = document.getElementById('deleteModal');
                modal.classList.add('hidden');
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }

            // Close modal with ESC key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeDeleteModal();
                }
            });

            // Close modal when clicking outside
            document.getElementById('deleteModal').addEventListener('click', function(event) {
                if (event.target === this) {
                    closeDeleteModal();
                }
            });
        </script>
    @endpush

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection
