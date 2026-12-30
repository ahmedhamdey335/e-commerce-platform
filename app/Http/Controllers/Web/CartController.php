<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CartController extends Controller
{
    /**
     * Display the customer's shopping cart.
     */
    public function index()
    {
        $cartItems = CartItem::with(['product.seller'])
            ->where('user_id', Auth::id())
            ->get();

        $totals = PricingService::calculateCartTotals($cartItems);

        return Inertia::render('Cart/Index', [
            'cartItems' => $cartItems->map(fn (CartItem $item): array => [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'product' => [
                    ...ProductController::serializeProduct($item->product),
                    'seller' => $item->product->seller ? [
                        'id' => $item->product->seller->id,
                        'name' => $item->product->seller->name,
                        'email' => $item->product->seller->email,
                        'role' => $item->product->seller->role,
                    ] : null,
                ],
            ])->values()->all(),
            'totals' => $totals,
        ]);
    }

    /**
     * Add an item to the cart.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->quantity > $product->stock) {
            return back()->with('error', 'Requested quantity exceeds available stock.');
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + (int) $request->quantity;
            if ($newQuantity > $product->stock) {
                return back()->with('error', 'Cannot add more of this item to cart. Only '.$product->stock.' in stock.');
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => (int) $request->quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart successfully.');
    }

    /**
     * Update quantity of a cart item.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if ((int) $request->quantity > $cartItem->product->stock) {
            return back()->with('error', 'Requested quantity exceeds available stock.');
        }

        $cartItem->update(['quantity' => (int) $request->quantity]);

        return back()->with('success', 'Cart updated.');
    }

    /**
     * Remove a cart item.
     */
    public function destroy($id)
    {
        $cartItem = CartItem::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->delete();

        return back()->with('success', 'Product removed from cart.');
    }
}
