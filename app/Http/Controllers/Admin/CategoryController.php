<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('order')->get();
        $christmasEnabled = \App\Models\Setting::get('christmas_section_enabled', '1') === '1';
        return view('admin.categories.index', compact('categories', 'christmasEnabled'));
    }

    /**
     * Show form for creating a new category.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:100|unique:categories,slug',
            'subtitle' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'image_url' => 'nullable|string',
        ]);

        $slug = $validated['slug'] ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        
        // Ensure uniqueness
        $baseSlug = $slug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $imagePath = $validated['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = 'cat_' . time() . '_' . Str::random(4) . '_' . $slug . '.' . $ext;
            $dest = public_path('images/categories');
            if (!File::isDirectory($dest)) {
                File::makeDirectory($dest, 0755, true, true);
            }
            $file->move($dest, $filename);
            $imagePath = 'images/categories/' . $filename;
        }

        $order = $validated['order'] ?? (Category::max('order') + 1);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'subtitle' => $validated['subtitle'] ?? null,
            'image' => $imagePath,
            'order' => $order,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.categories.index')->with('success', "Categoría '{$category->name}' creada con éxito.");
    }

    /**
     * Show form for editing an existing category.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update an existing category.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:100|unique:categories,slug,' . $category->id,
            'subtitle' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $imagePath = $category->image;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = 'cat_' . time() . '_' . Str::random(4) . '_' . Str::slug($validated['slug']) . '.' . $ext;
            $dest = public_path('images/categories');
            if (!File::isDirectory($dest)) {
                File::makeDirectory($dest, 0755, true, true);
            }
            $file->move($dest, $filename);
            $imagePath = 'images/categories/' . $filename;
        }

        $oldSlug = $category->slug;
        $newSlug = Str::slug($validated['slug']);

        $category->update([
            'name' => $validated['name'],
            'slug' => $newSlug,
            'subtitle' => $validated['subtitle'] ?? null,
            'image' => $imagePath,
            'order' => $validated['order'] ?? $category->order,
            'is_active' => $request->boolean('is_active', true),
        ]);

        // If slug changed, update associated products
        if ($oldSlug !== $newSlug) {
            $category->products()->update([
                'category_slug' => $newSlug,
                'category_label' => $category->name,
            ]);
        } else {
            $category->products()->update([
                'category_label' => $category->name,
            ]);
        }

        return redirect()->route('admin.categories.index')->with('success', "Categoría '{$category->name}' actualizada correctamente.");
    }

    /**
     * Delete a category.
     */
    public function destroy(Category $category)
    {
        $count = $category->products()->count();
        if ($count > 0) {
            return back()->with('error', "No se puede eliminar la categoría '{$category->name}' porque tiene {$count} producto(s) asignados. Reasigna los productos primero.");
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', "Categoría '{$name}' eliminada correctamente.");
    }

    /**
     * Toggle active status.
     */
    public function toggleStatus(Category $category)
    {
        $category->is_active = !$category->is_active;
        $category->save();

        $status = $category->is_active ? 'Activada' : 'Desactivada';
        return back()->with('success', "Categoría '{$category->name}' {$status}.");
    }
}
