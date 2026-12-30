<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\ProductController as WebProductController;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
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
        $query = Product::with(['categories', 'seller'])->orderByDesc('created_at');

        $rawSearch = $request->input('search', '');
        $search = is_scalar($rawSearch) ? trim((string) $rawSearch) : '';
        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        $rawCategory = $request->input('category', '');
        $category = (is_scalar($rawCategory) && ctype_digit((string) $rawCategory)) ? (string) $rawCategory : '';
        if ($category !== '') {
            $categoryId = (int) $category;
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId));
        }

        $rawSeller = $request->input('seller', '');
        $seller = (is_scalar($rawSeller) && ctype_digit((string) $rawSeller)) ? (string) $rawSeller : '';
        if ($seller !== '') {
            $query->where('user_id', (int) $seller);
        }

        $products = $query->paginate(12)->withQueryString()
            ->through(fn (Product $p): array => [
                ...WebProductController::serializeProduct($p),
                'seller' => $p->seller ? [
                    'id' => $p->seller->id,
                    'name' => $p->seller->name,
                    'email' => $p->seller->email,
                    'role' => $p->seller->role,
                ] : null,
            ]);

        $categories = Category::orderBy('name')->get(['id', 'name']);
        $sellers = User::whereIn('role', ['seller', 'admin'])->orderBy('name')->get(['id', 'name', 'role']);

        return Inertia::render('Admin/Products/Index', [
            'products' => $products,
            'categories' => $categories,
            'sellers' => $sellers,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'seller' => $seller,
            ],
        ]);
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get(['id', 'name', 'slug']);
        $sellers = User::whereIn('role', ['seller', 'admin'])->orderBy('name')->get(['id', 'name', 'role']);

        return Inertia::render('Admin/Products/Form', [
            'product' => null,
            'categories' => $categories,
            'sellers' => $sellers,
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();
        $validated['slug'] = Product::uniqueSlug($validated['name']);
        $validated['price'] = (int) round((float) $validated['price'] * 100);
        $validated['user_id'] = $request->filled('user_id') ? (int) $request->input('user_id') : Auth::id();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create(Arr::except($validated, ['categories']));
        $product->categories()->sync($request->input('categories', []));
        CatalogCache::flushProducts();

        return redirect()->route('admin.products.index')
            ->with('success', "Product '{$product->name}' created.");
    }

    public function edit(Product $product)
    {
        $product->load('categories');
        $categories = Category::orderBy('name')->get(['id', 'name', 'slug']);
        $sellers = User::whereIn('role', ['seller', 'admin'])->orderBy('name')->get(['id', 'name', 'role']);

        return Inertia::render('Admin/Products/Form', [
            'product' => [
                ...WebProductController::serializeProduct($product),
                'category_ids' => $product->categories->pluck('id')->all(),
            ],
            'categories' => $categories,
            'sellers' => $sellers,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        if (isset($validated['name'])) {
            $validated['slug'] = Product::uniqueSlug($validated['name'], $product->id);
        }
        if (isset($validated['price'])) {
            $validated['price'] = (int) round((float) $validated['price'] * 100);
        }
        if ($request->filled('user_id')) {
            $validated['user_id'] = (int) $request->input('user_id');
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update(Arr::except($validated, ['categories']));
        $product->categories()->sync($request->input('categories', []));
        CatalogCache::flushProducts();

        return redirect()->route('admin.products.index')
            ->with('success', "Product '{$product->name}' updated.");
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists()) {
            return redirect()->route('admin.products.index')
                ->with('error', 'Cannot delete a product linked to existing orders. Set its stock to 0 instead.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Product '{$name}' deleted.");
    }
}
