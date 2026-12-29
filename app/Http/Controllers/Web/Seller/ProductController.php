<?php

namespace App\Http\Controllers\Web\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Product::with('categories')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->input('search')).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        match ($request->input('stock')) {
            'low' => $query->where('stock', '>', 0)->where('stock', '<=', 5),
            'out' => $query->where('stock', '<=', 0),
            'in' => $query->where('stock', '>', 0),
            default => null,
        };

        $products = $query->paginate(12)->withQueryString();

        return view('seller.products', compact('products'));
    }

    public function create()
    {
        $this->authorize('create', Product::class);
        $categories = Category::orderBy('name')->get();

        return view('seller.products-form', [
            'product' => null,
            'categories' => $categories,
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $this->authorize('create', Product::class);

        $validated = $request->validated();
        $validated['slug'] = Product::uniqueSlug($validated['name']);
        $validated['price'] = (int) round((float) $validated['price'] * 100);
        $validated['user_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $categoryIds = $request->input('categories', []);
        $product = Product::create(Arr::except($validated, ['categories']));

        if (! empty($categoryIds)) {
            $product->categories()->sync($categoryIds);
            CatalogCache::flushProducts();
        }

        return redirect()->route('seller.products.index')
            ->with('success', "Product '{$product->name}' created successfully.");
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product);
        $product->load('categories');
        $categories = Category::orderBy('name')->get();

        return view('seller.products-form', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validated();

        if (isset($validated['name'])) {
            $validated['slug'] = Product::uniqueSlug($validated['name'], $product->id);
        }
        if (isset($validated['price'])) {
            $validated['price'] = (int) round((float) $validated['price'] * 100);
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update(Arr::except($validated, ['categories', 'user_id']));
        $product->categories()->sync($request->input('categories', []));
        CatalogCache::flushProducts();

        return redirect()->route('seller.products.index')
            ->with('success', "Product '{$product->name}' updated successfully.");
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        if ($product->orderItems()->exists()) {
            return redirect()->route('seller.products.index')
                ->with('error', 'This product cannot be deleted because it appears in existing orders. Set stock to 0 to unlist it instead.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('seller.products.index')
            ->with('success', "Product '{$name}' deleted.");
    }
}
