<?php

namespace Modules\Products\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Products\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['categories', 'user', 'images'])
            ->published()
            ->inStock();

        // Filter by condition (new/used)
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }

        // Filter by price range
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->priceRange($request->min_price, $request->max_price);
        }

        // Search by name or description
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $products = $query->paginate($request->get('per_page', 12));

        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::with(['categories', 'user', 'images'])->findOrFail($id);
        return response()->json($product);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'city' => 'nullable|string',
            'condition' => 'required|in:new,used',
            'category_ids' => 'required|array|size:1',
            'category_ids.*' => 'exists:categories,id',
            'images' => 'nullable|array',
            'images.*.url' => 'nullable|string',
            'images.*.alt_text' => 'nullable|string',
            'image_files' => 'nullable|array',
            'image_files.*' => 'image|max:2048', // 2MB Max
            'specifications' => 'nullable|array',
        ]);

        $validated['slug'] = \Str::slug($validated['name']);
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'published';

        $product = Product::create($validated);

        if ($request->has('category_ids')) {
            $product->categories()->sync($request->category_ids);
        }

        $imageIds = [];

        // Handle URL-based images
        if ($request->has('images')) {
            foreach ($request->images as $imgData) {
                if (!empty($imgData['url'])) {
                    $image = \App\Models\Image::create([
                        'url' => $imgData['url'],
                        'alt_text' => $imgData['alt_text'] ?? $product->name,
                    ]);
                    $imageIds[] = $image->id;
                }
            }
        }

        // Handle File uploads
        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $file) {
                $path = $file->store('products', 'public');
                $url = asset('storage/' . $path);

                $image = \App\Models\Image::create([
                    'url' => $url,
                    'alt_text' => $product->name,
                ]);
                $imageIds[] = $image->id;
            }
        }

        if (!empty($imageIds)) {
            $product->images()->sync($imageIds);
        }

        return response()->json($product->load(['categories', 'images']), 201);
    }

    public function myProducts(Request $request)
    {
        $query = Product::with(['categories', 'images'])
            ->where('user_id', auth()->id());

        // Optional status filter (published, draft, archived)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search/filtering can be added here if needed
        $query->orderBy('created_at', 'desc');

        $products = $query->paginate($request->get('per_page', 12));

        return response()->json($products);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'condition' => 'sometimes|in:new,used',
            'category_ids' => 'sometimes|array|size:1',
            'category_ids.*' => 'exists:categories,id',
            'status' => 'sometimes|in:draft,published,archived',
            'images' => 'nullable|array',
            'images.*.url' => 'required|string',
            'images.*.alt_text' => 'nullable|string',
            'specifications' => 'nullable|array',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = \Str::slug($validated['name']);
        }

        $product->update($validated);

        if ($request->has('category_ids')) {
            $product->categories()->sync($request->category_ids);
        }

        if ($request->has('images')) {
            $imageIds = [];
            foreach ($request->images as $imgData) {
                $image = \App\Models\Image::create($imgData);
                $imageIds[] = $image->id;
            }
            $product->images()->sync($imageIds);
        }

        return response()->json($product->load(['categories', 'images']));
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }
}
