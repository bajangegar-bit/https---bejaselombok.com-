<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with('category');

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('gallery_category_id', $request->category_id);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $galleries = $query->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $categories = GalleryCategory::active()->ordered()->get();

        $stats = [
            'total' => Gallery::count(),
            'images' => Gallery::where('type', 'image')->count(),
            'videos' => Gallery::where('type', 'video')->count(),
            'featured' => Gallery::where('is_featured', true)->count(),
        ];

        return view('admin.galleries.index', compact('galleries', 'categories', 'stats'));
    }

    public function create()
    {
        $categories = GalleryCategory::active()->ordered()->get();
        return view('admin.galleries.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gallery_category_id' => 'required|exists:gallery_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:image,video',
            'file' => 'required_if:type,image|nullable|image|mimes:jpeg,png,jpg,webp|max:10240', // 10MB
            'video_url' => 'required_if:type,video|nullable|url',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // 2MB for thumbnail
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'taken_at' => 'nullable|date',
            'photographer' => 'nullable|string|max:255',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        // Handle file upload for images
        if ($request->hasFile('file') && $validated['type'] === 'image') {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Store original image
            $validated['file_path'] = $file->storeAs('gallery/images', $filename, 'public');

            // Get image metadata
            $imageSize = getimagesize($file);
            $validated['metadata'] = [
                'width' => $imageSize[0] ?? null,
                'height' => $imageSize[1] ?? null,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ];
        }

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailFilename = 'thumb_' . time() . '_' . $thumbnail->getClientOriginalName();
            $validated['thumbnail_path'] = $thumbnail->storeAs('gallery/thumbnails', $thumbnailFilename, 'public');
        }

        // Handle video metadata
        if ($validated['type'] === 'video' && $validated['video_url']) {
            $validated['metadata'] = [
                'video_platform' => $this->getVideoPlatform($validated['video_url']),
                'video_id' => $this->getVideoId($validated['video_url']),
            ];
        }

        Gallery::create($validated);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Item galeri berhasil ditambahkan!');
    }

    public function show(Gallery $gallery)
    {
        $gallery->load('category');
        return view('admin.galleries.show', compact('gallery'));
    }

    public function edit(Gallery $gallery)
    {
        $categories = GalleryCategory::active()->ordered()->get();
        return view('admin.galleries.edit', compact('gallery', 'categories'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'gallery_category_id' => 'required|exists:gallery_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:image,video',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240', // 10MB
            'video_url' => 'required_if:type,video|nullable|url',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'taken_at' => 'nullable|date',
            'photographer' => 'nullable|string|max:255',
            'remove_file' => 'nullable|boolean',
            'remove_thumbnail' => 'nullable|boolean',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? $gallery->sort_order;

        // Handle file removal
        if ($request->has('remove_file') && $gallery->file_path) {
            Storage::disk('public')->delete($gallery->file_path);
            $validated['file_path'] = null;
        }

        // Handle thumbnail removal
        if ($request->has('remove_thumbnail') && $gallery->thumbnail_path) {
            Storage::disk('public')->delete($gallery->thumbnail_path);
            $validated['thumbnail_path'] = null;
        }

        // Handle new file upload
        if ($request->hasFile('file') && $validated['type'] === 'image') {
            // Delete old file
            if ($gallery->file_path) {
                Storage::disk('public')->delete($gallery->file_path);
            }

            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $validated['file_path'] = $file->storeAs('gallery/images', $filename, 'public');

            // Update metadata
            $imageSize = getimagesize($file);
            $validated['metadata'] = [
                'width' => $imageSize[0] ?? null,
                'height' => $imageSize[1] ?? null,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ];
        }

        // Handle new thumbnail upload
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail
            if ($gallery->thumbnail_path) {
                Storage::disk('public')->delete($gallery->thumbnail_path);
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnailFilename = 'thumb_' . time() . '_' . $thumbnail->getClientOriginalName();
            $validated['thumbnail_path'] = $thumbnail->storeAs('gallery/thumbnails', $thumbnailFilename, 'public');
        }

        // Update video metadata if needed
        if ($validated['type'] === 'video' && isset($validated['video_url'])) {
            $currentMetadata = $gallery->metadata ?? [];
            $validated['metadata'] = array_merge($currentMetadata, [
                'video_platform' => $this->getVideoPlatform($validated['video_url']),
                'video_id' => $this->getVideoId($validated['video_url']),
            ]);
        }

        // Remove upload fields from validated data if no new files
        unset($validated['remove_file'], $validated['remove_thumbnail']);
        if (!$request->hasFile('file')) {
            unset($validated['file']);
        }
        if (!$request->hasFile('thumbnail')) {
            unset($validated['thumbnail']);
        }

        $gallery->update($validated);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Item galeri berhasil diperbarui!');
    }

    public function destroy(Gallery $gallery)
    {
        // Delete associated files
        if ($gallery->file_path) {
            Storage::disk('public')->delete($gallery->file_path);
        }
        if ($gallery->thumbnail_path) {
            Storage::disk('public')->delete($gallery->thumbnail_path);
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Item galeri berhasil dihapus!');
    }

    private function getVideoPlatform($url)
    {
        if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            return 'youtube';
        }
        if (strpos($url, 'vimeo.com') !== false) {
            return 'vimeo';
        }
        return 'other';
    }

    private function getVideoId($url)
    {
        // YouTube
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return $matches[1];
        }

        // Vimeo
        if (preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
