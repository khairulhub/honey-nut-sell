<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if (!$product) continue;

            $price = $product->effectivePrice();
            $lineSubtotal = $price * $item['quantity'];
            $subtotal += $lineSubtotal;

            $cartItems[] = (object) [
                'id'         => $product->id,
                'product'    => $product,
                'quantity'   => $item['quantity'],
                'unit_price' => $price,
                'subtotal'   => $lineSubtotal,
            ];
        }

        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request, $productId)
    {
        $product = Product::active()->findOrFail($productId);
        $quantity = max(1, (int) $request->get('quantity', 1));

        if ($product->stock < $quantity) {
            return back()->with('error', __('messages.out_of_stock_or_insufficient', ['stock' => $product->stock]));
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', __('messages.added_to_cart', ['name' => app()->getLocale() === 'bn' ? $product->name_bn : $product->name_en]));
    }

    public function update(Request $request)
    {
        $request->validate([
            'quantities'   => 'required|array',
            'quantities.*' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        foreach ($request->quantities as $id => $qty) {
            if (isset($cart[$id])) {
                $product = Product::find($id);
                if ($product && $product->stock >= $qty) {
                    $cart[$id]['quantity'] = $qty;
                }
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', __('messages.cart_updated'));
    }

    public function remove($productId)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', __('messages.item_removed'));
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', __('messages.cart_cleared'));
    }

    public function count()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) $total += $item['quantity'];
        return response()->json(['count' => $total]);
    }
}
