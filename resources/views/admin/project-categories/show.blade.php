@extends('layouts.admin')

@section('title', 'Detail Kategori Proyek')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.project-categories.index') }}" 
               class="flex items-center text-gray-600 hover:text-gray-800 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
            <div class="text-gray-400">|</div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $projectCategory->name }}</h1>
            @if($projectCategory->is_active)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    <i class="fas fa-check-circle mr-1"></i>
                    Aktif
                </span>
            @else
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    <i class="fas fa-times-circle mr-1"></i>
                    Tidak Aktif
                </span>
            @endif
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.project-categories.edit', $projectCategory) }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                <i class="fas fa-edit mr-2"></i>
                Edit Kategori
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Category Info -->
    <div class="lg:col-span-1">
        <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Informasi Kategori</h3>
            </div>
            <div class="px-6 py-4 space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nama</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $projectCategory->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Slug</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-mono bg-gray-50 px-2 py-1 rounded">{{ $projectCategory->slug }}</dd>
                </div>
                @if($projectCategory->description)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $projectCategory->description }}</dd>
                </div>
                @endif
                <div>
                    <dt class="text-sm font-medium text-gray-500">Urutan</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $projectCategory->sort_order ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Dibuat</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $projectCategory->created_at->format('d M Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Diperbarui</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $projectCategory->updated_at->format('d M Y H:i') }}</dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Projects in this category -->
    <div class="lg:col-span-2">
        <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900">
                        Proyek dalam Kategori Ini
                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $projectCategory->projects->count() }}
                        </span>
                    </h3>
                    <a href="{{ route('admin.projects.create') }}?category={{ $projectCategory->id }}" 
                       class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Proyek
                    </a>
                </div>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($projectCategory->projects as $project)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                @if($project->featured_image)
                                    <div class="flex-shrink-0 h-12 w-12">
                                        <img class="h-12 w-12 rounded-lg object-cover" 
                                             src="{{ Storage::url($project->featured_image) }}" 
                                             alt="{{ $project->title }}">
                                    </div>
                                @else
                                    <div class="flex-shrink-0 h-12 w-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-folder text-gray-400"></i>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">{{ $project->title }}</h4>
                                    <p class="text-sm text-gray-500">
                                        {{ Str::limit($project->short_description ?? $project->description, 80) }}
                                    </p>
                                    <div class="flex items-center space-x-4 mt-1">
                                        @if($project->is_active)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i>
                                                Tidak Aktif
                                            </span>
                                        @endif
                                        @if($project->is_featured)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-star mr-1"></i>
                                                Unggulan
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.projects.show', $project) }}" 
                                   class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.projects.edit', $project) }}" 
                                   class="text-blue-400 hover:text-blue-600 transition-colors">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-12 text-center">
                        <i class="fas fa-folder-open text-gray-300 text-4xl mb-4"></i>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Belum ada proyek</h4>
                        <p class="text-gray-500 mb-4">Kategori ini belum memiliki proyek</p>
                        <a href="{{ route('admin.projects.create') }}?category={{ $projectCategory->id }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Proyek Pertama
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
