<?php

namespace App\Http\Controllers\Web\Seller;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\ProductController as WebProductController;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Product::with('categories')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at');

        $rawSearch = $request->input('search', '');
        $search = is_scalar($rawSearch) ? trim((string) $rawSearch) : '';
        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        $rawStock = $request->input('stock', '');
        $stock = is_scalar($rawStock) ? (string) $rawStock : '';
        match ($stock) {
            'low' => $query->where('stock', '>', 0)->where('stock', '<=', 5),
            'out' => $query->where('stock', '<=', 0),
            'in' => $query->where('stock', '>', 0),
            default => null,
        };

        $products = $query->paginate(12)->withQueryString()
            ->through(fn (Product $p): array => WebProductController::serializeProduct($p));

        return Inertia::render('Seller/Products/Index', [
            'products' => $products,
            'filters' => [
                'search' => $search,
                'stock' => $stock,
            ],
        ]);
    }

    public function create()
    {
        $this->authorize('create', Product::class);
        $categories = Category::orderBy('name')->get(['id', 'name', 'slug']);

        return Inertia::render('Seller/Products/Form', [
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
        $categories = Category::orderBy('name')->get(['id', 'name', 'slug']);

        return Inertia::render('Seller/Products/Form', [
            'product' => [
                ...WebProductController::serializeProduct($product),
                'category_ids' => $product->categories->pluck('id')->all(),
            ],
            'categories' => $categories,
        ]);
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
