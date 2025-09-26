<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $categories = GalleryCategory::active()
            ->withCount('galleries')
            ->ordered()
            ->get();

        $query = Gallery::with('category')
            ->active()
            ->ordered();

        // Filter by category
        if ($request->filled('category')) {
            if ($request->category !== 'all') {
                $query->where('gallery_category_id', $request->category);
            }
        }

        // Filter by type
        if ($request->filled('type')) {
            if ($request->type !== 'all') {
                $query->where('type', $request->type);
            }
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $galleries = $query->paginate(12)->withQueryString();
        
        $selectedCategory = $request->category;
        $selectedType = $request->type;
        $searchTerm = $request->search;

        // Statistics
        $totalGalleries = Gallery::active()->count();
        $totalImages = Gallery::active()->where('type', 'image')->count();
        $totalVideos = Gallery::active()->where('type', 'video')->count();

        return view('frontend.gallery.index', compact(
            'galleries', 
            'categories', 
            'selectedCategory', 
            'selectedType', 
            'searchTerm',
            'totalGalleries',
            'totalImages',
            'totalVideos'
        ));
    }

    public function show(Gallery $gallery)
    {
        if (!$gallery->is_active) {
            abort(404);
        }

        $gallery->load('category');
        
        // Get related galleries from same category
        $relatedGalleries = Gallery::with('category')
            ->active()
            ->where('gallery_category_id', $gallery->gallery_category_id)
            ->where('id', '!=', $gallery->id)
            ->ordered()
            ->limit(6)
            ->get();

        // Get next and previous galleries
        $nextGallery = Gallery::active()
            ->where('id', '>', $gallery->id)
            ->orderBy('id')
            ->first();

        $previousGallery = Gallery::active()
            ->where('id', '<', $gallery->id)
            ->orderBy('id', 'desc')
            ->first();

        return view('frontend.gallery.show', compact(
            'gallery', 
            'relatedGalleries', 
            'nextGallery', 
            'previousGallery'
        ));
    }

    public function category(GalleryCategory $category)
    {
        if (!$category->is_active) {
            abort(404);
        }

        $galleries = $category->galleries()
            ->active()
            ->ordered()
            ->paginate(12);

        return view('frontend.gallery.category', compact('category', 'galleries'));
    }
}
