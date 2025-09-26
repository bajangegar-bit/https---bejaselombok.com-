<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryCategoryController extends Controller
{
    public function index()
    {
        $categories = GalleryCategory::withCount('galleries')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10);
        
        return view('admin.gallery-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.gallery-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:gallery_categories',
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['color'] = $validated['color'] ?? '#3B82F6';

        GalleryCategory::create($validated);

        return redirect()->route('admin.gallery-categories.index')
            ->with('success', 'Kategori galeri berhasil ditambahkan!');
    }

    public function show(GalleryCategory $galleryCategory)
    {
        $category = $galleryCategory->loadCount('galleries');
        
        $galleries = $category->galleries()
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->paginate(12);
            
        $imageCount = $category->galleries()->where('type', 'image')->count();
        $videoCount = $category->galleries()->where('type', 'video')->count();
        
        return view('admin.gallery-categories.show', compact('category', 'galleries', 'imageCount', 'videoCount'));
    }

    public function edit(GalleryCategory $galleryCategory)
    {
        $category = $galleryCategory;
        return view('admin.gallery-categories.edit', compact('category'));
    }

    public function update(Request $request, GalleryCategory $galleryCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:gallery_categories,slug,' . $galleryCategory->id,
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? $galleryCategory->sort_order;
        $validated['color'] = $validated['color'] ?? $galleryCategory->color;

        $galleryCategory->update($validated);

        return redirect()->route('admin.gallery-categories.index')
            ->with('success', 'Kategori galeri berhasil diperbarui!');
    }

    public function destroy(GalleryCategory $galleryCategory)
    {
        // Check if category has galleries
        if ($galleryCategory->galleries()->count() > 0) {
            return redirect()->route('admin.gallery-categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki galeri!');
        }

        $galleryCategory->delete();

        return redirect()->route('admin.gallery-categories.index')
            ->with('success', 'Kategori galeri berhasil dihapus!');
    }
}
