<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\CartItem;
use App\Services\CheckoutService;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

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
        $addresses = Address::where('user_id', $user->id)->latest()->get(['id', 'title', 'address', 'city', 'postal_code', 'country']);

        return Inertia::render('Checkout/Index', [
            'cartItems' => $cartItems->map(fn (CartItem $item): array => [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'product' => ProductController::serializeProduct($item->product),
            ])->values()->all(),
            'totals' => $totals,
            'addresses' => $addresses,
        ]);
    }

    /**
     * Process checkout inside a transaction with row-level product locks.
     */
    public function store(Request $request, CheckoutService $checkoutService)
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
            $order = $checkoutService->placeOrder($user, $shippingAddress, $newAddressPayload);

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
        $orderId = session('order_id');
        if (! $orderId) {
            return redirect()->route('home');
        }

        return Inertia::render('Checkout/Success', [
            'orderId' => (int) $orderId,
        ]);
    }
}
