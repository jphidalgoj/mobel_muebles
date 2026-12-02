<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of products with filters.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categorySlug = $request->input('category');
        $stockStatus = $request->input('stock');

        $query = Product::with('category')->orderBy('order')->orderByDesc('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('badge', 'like', "%{$search}%");
            });
        }

        if ($categorySlug && $categorySlug !== 'todos') {
            $query->where('category_slug', $categorySlug);
        }

        if ($stockStatus !== null && $stockStatus !== '') {
            $query->where('in_stock', $stockStatus === '1');
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('order')->get();

        // Metrics for dashboard cards
        $metrics = [
            'total' => Product::count(),
            'in_stock' => Product::where('in_stock', true)->count(),
            'out_of_stock' => Product::where('in_stock', false)->count(),
            'featured' => Product::where('is_featured', true)->count(),
            'categories' => $categories->count(),
        ];

        $christmasEnabled = \App\Models\Setting::get('christmas_section_enabled', '1') === '1';

        return view('admin.products.index', compact('products', 'categories', 'metrics', 'search', 'categorySlug', 'stockStatus', 'christmasEnabled'));
    }

    /**
     * Show form for creating a new product.
     */
    public function create()
    {
        $categories = Category::orderBy('order')->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'badge' => 'nullable|string|max:100',
            'rating' => 'nullable|numeric|between:1,5',
            'description' => 'nullable|string',
            'dimensions' => 'nullable|string|max:255',
            'materials' => 'nullable|string',
            'image_file' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'in_stock' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'colors_input' => 'nullable|string',
            'variants_json' => 'nullable|string',
        ]);

        $category = Category::findOrFail($validated['category_id']);

        // Handle Main Image upload
        $imagePath = '';
        if ($request->hasFile('image_file')) {
            $imagePath = $this->storeUploadedImage($request->file('image_file'), $validated['name']);
        }

        // Handle Gallery Images upload
        $gallery = [];
        if ($imagePath) {
            $gallery[] = $imagePath;
        }

        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $idx => $gFile) {
                if ($gFile && $gFile->isValid()) {
                    $gallery[] = $this->storeUploadedImage($gFile, $validated['name'], (string) $idx);
                }
            }
        }

        // Parse colors
        $colors = [];
        if (!empty($validated['colors_input'])) {
            $colors = array_filter(array_map('trim', explode(',', $validated['colors_input'])));
        }

        // Parse variants
        $variants = [];
        if (!empty($validated['variants_json'])) {
            $decoded = json_decode($validated['variants_json'], true);
            if (is_array($decoded)) {
                $variants = $decoded;
            }
        }

        // Unique slug
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $product = Product::create([
            'category_id' => $category->id,
            'slug' => $slug,
            'name' => $validated['name'],
            'category_slug' => $category->slug,
            'category_label' => $category->name,
            'price' => $validated['price'],
            'old_price' => $validated['old_price'] ?? null,
            'badge' => $validated['badge'] ?? null,
            'rating' => $validated['rating'] ?? 5.0,
            'reviews' => 1,
            'image' => $imagePath,
            'gallery' => $gallery,
            'description' => $validated['description'] ?? '',
            'dimensions' => $validated['dimensions'] ?? '',
            'materials' => $validated['materials'] ?? '',
            'colors' => $colors,
            'variants' => $variants,
            'in_stock' => $request->boolean('in_stock', true),
            'is_featured' => $request->boolean('is_featured', false),
            'order' => Product::max('order') + 1,
        ]);

        return redirect()->route('dashboard')->with('success', "¡Producto '{$product->name}' creado con éxito!");
    }

    /**
     * Show form for editing an existing product.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('order')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'badge' => 'nullable|string|max:100',
            'rating' => 'nullable|numeric|between:1,5',
            'description' => 'nullable|string',
            'dimensions' => 'nullable|string|max:255',
            'materials' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'remove_gallery' => 'nullable|array',
            'remove_gallery.*' => 'string',
            'in_stock' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'colors_input' => 'nullable|string',
            'variants_json' => 'nullable|string',
        ]);

        $category = Category::findOrFail($validated['category_id']);

        $imagePath = $product->image;
        $gallery = is_array($product->gallery) ? $product->gallery : ($imagePath ? [$imagePath] : []);

        // Remove selected gallery images if requested
        $removedPaths = $request->input('remove_gallery', []);
        if (is_array($removedPaths) && count($removedPaths) > 0) {
            $gallery = array_values(array_filter($gallery, fn ($img) => !in_array($img, $removedPaths, true)));
            if (in_array($imagePath, $removedPaths, true) && !empty($gallery)) {
                $imagePath = $gallery[0];
            }
        }

        // Upload new main image if provided
        if ($request->hasFile('image_file')) {
            $imagePath = $this->storeUploadedImage($request->file('image_file'), $validated['name']);

            // Prepend new image to gallery
            if (!in_array($imagePath, $gallery, true)) {
                array_unshift($gallery, $imagePath);
            }
        }

        // Upload new gallery files if provided
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $idx => $gFile) {
                if ($gFile && $gFile->isValid()) {
                    $gallery[] = $this->storeUploadedImage($gFile, $validated['name'], (string) $idx);
                }
            }
        }

        if (is_array($removedPaths) && in_array($imagePath, $removedPaths, true) && !empty($gallery)) {
            $imagePath = $gallery[0];
        }

        if ($imagePath && !in_array($imagePath, $gallery, true) && count($gallery) === 0) {
            $gallery[] = $imagePath;
        }

        // Parse colors
        $colors = $product->colors ?: [];
        if ($request->has('colors_input')) {
            $colors = array_filter(array_map('trim', explode(',', $validated['colors_input'])));
        }

        // Parse variants
        $variants = [];
        if (!empty($validated['variants_json'])) {
            $decoded = json_decode($validated['variants_json'], true);
            if (is_array($decoded)) {
                $variants = $decoded;
            }
        }

        $product->update([
            'category_id' => $category->id,
            'name' => $validated['name'],
            'category_slug' => $category->slug,
            'category_label' => $category->name,
            'price' => $validated['price'],
            'old_price' => $validated['old_price'] ?? null,
            'badge' => $validated['badge'] ?? null,
            'rating' => $validated['rating'] ?? $product->rating,
            'image' => $imagePath,
            'gallery' => array_values(array_unique($gallery)),
            'description' => $validated['description'] ?? '',
            'dimensions' => $validated['dimensions'] ?? '',
            'materials' => $validated['materials'] ?? '',
            'colors' => $colors,
            'variants' => $variants,
            'in_stock' => $request->boolean('in_stock', true),
            'is_featured' => $request->boolean('is_featured', false),
        ]);

        return redirect()->route('dashboard')->with('success', "¡Producto '{$product->name}' actualizado correctamente!");
    }

    /**
     * Delete an existing product.
     */
    public function destroy(Product $product)
    {
        $name = $product->name;
        $candidateFiles = array_values(array_unique(array_filter(array_merge(
            [$product->image],
            is_array($product->gallery) ? $product->gallery : []
        ))));

        $product->delete();

        // Remove uploaded product files only if inside images/products/ and unused elsewhere
        foreach ($candidateFiles as $relPath) {
            $norm = ltrim(str_replace('\\', '/', $relPath), '/');
            if (!str_starts_with($norm, 'images/products/')) {
                continue;
            }
            $stillUsed = Product::where('image', $relPath)
                ->orWhereJsonContains('gallery', $relPath)
                ->exists();
            if (!$stillUsed) {
                $fullPath = public_path($norm);
                if (File::isFile($fullPath)) {
                    File::delete($fullPath);
                }
            }
        }

        return redirect()->route('dashboard')->with('success', "El producto '{$name}' ha sido eliminado.");
    }

    /**
     * Store an uploaded image in public/images/products with lowercase extension.
     */
    private function storeUploadedImage($file, string $productName, string $suffix = ''): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $slug = Str::slug($productName) ?: 'producto';
        $part = $suffix !== '' ? "_{$suffix}" : '';
        $filename = time() . '_' . Str::random(5) . $part . '_' . $slug . '.' . $ext;
        $destination = public_path('images/products');

        if (!File::isDirectory($destination)) {
            File::makeDirectory($destination, 0755, true, true);
        }

        $file->move($destination, $filename);

        return 'images/products/' . $filename;
    }

    /**
     * Quick stock status toggle.
     */
    public function toggleStock(Product $product)
    {
        $product->in_stock = !$product->in_stock;
        $product->save();

        $status = $product->in_stock ? 'En Stock' : 'Agotado';
        return back()->with('success', "Estado de '{$product->name}' actualizado a {$status}.");
    }
}
