<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = ProjectCategory::withCount('projects')->latest()->paginate(10);
        return view('admin.project-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.project-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:project_categories',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $validated['is_active'] = $request->has('is_active');

        ProjectCategory::create($validated);

        return redirect()->route('admin.project-categories.index')->with('success', 'Kategori proyek berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProjectCategory $projectCategory)
    {
        $projectCategory->load(['projects' => function ($query) {
            $query->latest()->take(10);
        }]);

        return view('admin.project-categories.show', compact('projectCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProjectCategory $projectCategory)
    {
        return view('admin.project-categories.edit', compact('projectCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProjectCategory $projectCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:project_categories,slug,' . $projectCategory->id,
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $validated['is_active'] = $request->has('is_active');

        $projectCategory->update($validated);

        return redirect()->route('admin.project-categories.index')->with('success', 'Kategori proyek berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProjectCategory $projectCategory)
    {
        try {
            // Check if category has projects
            if ($projectCategory->projects()->count() > 0) {
                return redirect()->route('admin.project-categories.index')
                    ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki proyek.');
            }

            $projectCategory->delete();

            return redirect()->route('admin.project-categories.index')->with('success', 'Kategori proyek berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('admin.project-categories.index')->with('error', $e->getMessage());
        }
    }
}
