<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CatalogCache;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function index()
    {
        $user = Auth::user();
        $cartItems = CartItem::with('product')->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $totals = PricingService::calculateCartTotals($cartItems);
        $subtotal = $totals['subtotal'];
        $addresses = Address::where('user_id', $user->id)->latest()->get();

        return view('checkout.index', compact('cartItems', 'subtotal', 'totals', 'addresses'));
    }

    /**
     * Process checkout inside a transaction with row-level product locks.
     */
    public function store(Request $request)
    {
        $request->validate([
            'address_id' => 'nullable|integer|exists:addresses,id',
            'address_title' => 'nullable|string|max:100',
            'new_address' => 'required_without:address_id|nullable|string|max:255',
            'city' => 'required_without:address_id|nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'required_without:address_id|nullable|string|max:255',
        ]);

        $user = Auth::user();
        $saveNewAddress = false;
        $newAddressPayload = null;

        if ($request->filled('address_id')) {
            $addressModel = Address::where('user_id', $user->id)->findOrFail($request->address_id);
            $shippingParts = array_filter([
                $addressModel->address,
                $addressModel->city,
                $addressModel->postal_code,
                $addressModel->country,
            ]);
            $shippingAddress = implode(', ', $shippingParts);
        } else {
            $shippingParts = array_filter([
                trim((string) $request->new_address),
                trim((string) $request->city),
                trim((string) $request->postal_code),
                trim((string) $request->country),
            ]);
            $shippingAddress = implode(', ', $shippingParts);

            if ($request->boolean('save_address')) {
                $saveNewAddress = true;
                $newAddressPayload = [
                    'user_id' => $user->id,
                    'title' => trim((string) $request->input('address_title')) ?: 'Home',
                    'address' => trim((string) $request->new_address),
                    'city' => trim((string) $request->city),
                    'postal_code' => trim((string) $request->postal_code) ?: null,
                    'country' => trim((string) $request->country),
                ];
            }
        }

        try {
            $order = DB::transaction(function () use ($user, $shippingAddress, $saveNewAddress, $newAddressPayload) {
                $cartItems = CartItem::where('user_id', $user->id)
                    ->orderBy('product_id')
                    ->lockForUpdate()
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new \RuntimeException('Your cart is empty.');
                }

                $productIds = $cartItems->pluck('product_id')->unique()->sort()->values();
                $lockedProducts = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($cartItems as $item) {
                    $product = $lockedProducts->get($item->product_id);
                    if (! $product || $item->quantity > $product->stock) {
                        $name = $product?->name ?? 'Item';
                        throw new \RuntimeException("Product '{$name}' does not have enough stock.");
                    }
                    $item->setRelation('product', $product);
                }

                if ($saveNewAddress && $newAddressPayload) {
                    Address::create($newAddressPayload);
                }

                $totals = PricingService::calculateCartTotals($cartItems);

                $order = Order::create([
                    'user_id' => $user->id,
                    'total_price' => $totals['total'],
                    'status' => 'pending',
                    'address' => $shippingAddress,
                ]);

                foreach ($cartItems as $item) {
                    $product = $lockedProducts->get($item->product_id);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $product->price,
                    ]);

                    $product->decrement('stock', $item->quantity);
                }

                CartItem::where('user_id', $user->id)->delete();

                return $order;
            });

            CatalogCache::flushProducts();

            return redirect()->route('checkout.success')->with('order_id', $order->id);
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Display order confirmation page.
     */
    public function confirmation()
    {
        if (! session('order_id')) {
            return redirect()->route('home');
        }

        return view('checkout.success');
    }
}
