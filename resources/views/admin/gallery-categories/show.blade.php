@extends('layouts.admin')

@section('title', 'Detail Kategori Galeri')

@section('content')
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('admin.gallery-categories.index') }}"
                   class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700 mr-3">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Kembali
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Detail Kategori Galeri</h1>
                    <p class="mt-1 text-sm text-gray-600">Informasi lengkap kategori galeri</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.gallery-categories.edit', $category) }}"
                   class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition duration-150 ease-in-out">
                    <i class="fas fa-edit mr-2"></i>
                    Edit
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-6">
                <div class="flex items-start justify-between mb-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-12 w-12 rounded-full mr-4" 
                             style="background-color: {{ $category->color }}"></div>
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900">{{ $category->name }}</h2>
                            <p class="text-sm text-gray-500">
                                <code class="bg-gray-100 px-2 py-1 rounded text-xs">{{ $category->slug }}</code>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if($category->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1"></i>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times mr-1"></i>
                                Tidak Aktif
                            </span>
                        @endif
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            Urutan: {{ $category->sort_order }}
                        </span>
                    </div>
                </div>

                @if($category->description)
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-700 mb-2">Deskripsi</h3>
                        <p class="text-gray-600">{{ $category->description }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-gray-700">Dibuat:</span>
                        <span class="text-gray-600">{{ $category->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Diperbarui:</span>
                        <span class="text-gray-600">{{ $category->updated_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Gallery Items -->
            @if($galleries->count() > 0)
                <div class="mt-6 bg-white shadow-sm border border-gray-200 rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900">Galeri dalam Kategori Ini</h3>
                            <span class="text-sm text-gray-500">{{ $galleries->total() }} item</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach($galleries as $gallery)
                                <div class="relative group">
                                    <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden">
                                        @if($gallery->type === 'image')
                                            @if($gallery->thumbnail_url)
                                                <img src="{{ $gallery->thumbnail_url }}" 
                                                     alt="{{ $gallery->title }}"
                                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <i class="fas fa-image text-gray-400 text-2xl"></i>
                                                </div>
                                            @endif
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-gray-800">
                                                <i class="fas fa-play text-white text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-200 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100">
                                        <a href="{{ route('admin.galleries.show', $gallery) }}"
                                           class="bg-white text-gray-900 px-3 py-1 rounded-md text-sm font-medium">
                                            <i class="fas fa-eye mr-1"></i>
                                            Lihat
                                        </a>
                                    </div>
                                    <div class="mt-2">
                                        <p class="text-xs font-medium text-gray-900 truncate">{{ $gallery->title }}</p>
                                        <p class="text-xs text-gray-500">
                                            <i class="fas fa-{{ $gallery->type === 'image' ? 'image' : 'video' }} mr-1"></i>
                                            {{ ucfirst($gallery->type) }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if ($galleries->hasPages())
                            <div class="mt-6 border-t border-gray-200 pt-4">
                                {{ $galleries->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Statistics Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Statistik</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Total Galeri</span>
                        <span class="text-lg font-semibold text-gray-900">{{ $category->galleries_count }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Gambar</span>
                        <span class="text-lg font-semibold text-blue-600">{{ $imageCount }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Video</span>
                        <span class="text-lg font-semibold text-purple-600">{{ $videoCount }}</span>
                    </div>
                </div>
            </div>

            @if($category->galleries_count > 0)
                <div class="mt-6 bg-white shadow-sm border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Aksi Cepat</h3>
                    <div class="space-y-3">
                        <a href="{{ route('admin.galleries.index', ['category' => $category->id]) }}"
                           class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                            <i class="fas fa-images mr-2"></i>
                            Lihat Semua Galeri
                        </a>
                        <a href="{{ route('admin.galleries.create', ['category' => $category->id]) }}"
                           class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-medium text-sm text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Galeri
                        </a>
                    </div>
                </div>
            @else
                <div class="mt-6 bg-white shadow-sm border border-gray-200 rounded-lg p-6">
                    <div class="text-center">
                        <i class="fas fa-images text-gray-300 text-3xl mb-3"></i>
                        <h3 class="text-sm font-medium text-gray-900 mb-2">Belum ada galeri</h3>
                        <p class="text-xs text-gray-500 mb-4">Tambahkan galeri pertama dalam kategori ini</p>
                        <a href="{{ route('admin.galleries.create', ['category' => $category->id]) }}"
                           class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md font-medium text-xs text-white hover:bg-blue-700">
                            <i class="fas fa-plus mr-1"></i>
                            Tambah Galeri
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
