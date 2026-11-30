<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentSetting;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', __('messages.cart_empty_checkout'));
        }

        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if (!$product) continue;

            $price = $product->effectivePrice();
            $lineSubtotal = $price * $item['quantity'];
            $subtotal += $lineSubtotal;

            $cartItems[] = (object) [
                'product'    => $product,
                'quantity'   => $item['quantity'],
                'unit_price' => $price,
                'subtotal'   => $lineSubtotal,
            ];
        }

        $shippingCost = $subtotal > 0 ? 60 : 0; // flat 60 TK inside BD
        $total = $subtotal + $shippingCost;

        $paymentMethods = PaymentSetting::active()
            ->group('payment')
            ->orderBy('sort_order')
            ->get();

        return view('checkout.index', compact('cartItems', 'subtotal', 'shippingCost', 'total', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'       => 'required|string|max:120',
            'customer_phone'      => 'required|string|max:20',
            'customer_email'      => 'nullable|email|max:120',
            'shipping_address'    => 'required|string|max:500',
            'city'                => 'required|string|max:60',
            'district'            => 'required|string|max:60',
            'postal_code'         => 'nullable|string|max:20',
            'notes'               => 'nullable|string|max:500',
            'payment_method'      => 'required|in:bkash,nagad,rocket',
            'transaction_id'      => 'required|string|max:50',
            'payment_screenshot'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', __('messages.cart_empty'));
        }

        // Build cart snapshot + re-validate stock
        $items = [];
        $subtotal = 0;
        foreach ($cart as $id => $cartItem) {
            $product = Product::find($id);
            if (!$product) continue;
            if ($product->stock < $cartItem['quantity']) {
                return redirect()->route('cart.index')
                    ->with('error', __('messages.out_of_stock_or_insufficient', ['stock' => $product->stock]));
            }
            $price = $product->effectivePrice();
            $lineSubtotal = $price * $cartItem['quantity'];
            $subtotal += $lineSubtotal;
            $items[] = [
                'product'    => $product,
                'quantity'   => $cartItem['quantity'],
                'unit_price' => $price,
                'subtotal'   => $lineSubtotal,
            ];
        }

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', __('messages.cart_empty'));
        }

        $shippingCost = 60;
        $total = $subtotal + $shippingCost;

        // Resolve payment number from PaymentSetting
        $paymentNumber = PaymentSetting::get($validated['payment_method'].'_number');

        $screenshotPath = null;
        if ($request->hasFile('payment_screenshot')) {
            $screenshotPath = $request->file('payment_screenshot')
                ->store('payments', 'public');
        }

        $order = Order::create([
            'user_id'            => auth()->id(),
            'customer_name'      => $validated['customer_name'],
            'customer_phone'     => $validated['customer_phone'],
            'customer_email'     => $validated['customer_email'] ?? null,
            'shipping_address'   => $validated['shipping_address'],
            'city'               => $validated['city'],
            'district'           => $validated['district'],
            'postal_code'        => $validated['postal_code'] ?? null,
            'notes'              => $validated['notes'] ?? null,
            'subtotal'           => $subtotal,
            'shipping_cost'      => $shippingCost,
            'total'              => $total,
            'payment_method'     => $validated['payment_method'],
            'payment_number'     => $paymentNumber,
            'transaction_id'     => $validated['transaction_id'],
            'payment_screenshot' => $screenshotPath,
            'payment_status'     => 'pending',
            'status'             => 'pending',
            'paid_at'            => now(),
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id'         => $order->id,
                'product_id'       => $item['product']->id,
                'product_name_en'  => $item['product']->name_en,
                'product_name_bn'  => $item['product']->name_bn,
                'product_image'    => $item['product']->image,
                'price'            => $item['unit_price'],
                'quantity'         => $item['quantity'],
                'subtotal'         => $item['subtotal'],
            ]);

            // Reduce stock
            $item['product']->decrement('stock', $item['quantity']);
        }

        // Clear cart
        session()->forget('cart');

        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', __('messages.order_placed_successfully'));
    }

    public function success($orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();
        return view('checkout.success', compact('order'));
    }

    public function invoice($orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        $siteSettings = (object) [
            'company_name'      => env('COMPANY_NAME', 'Honey Nut Sell'),
            'company_name_bn'   => env('COMPANY_NAME_BN', 'হানি নাট সেল'),
            'company_phone'     => env('COMPANY_PHONE', '+880 1700-000000'),
            'company_email'     => env('COMPANY_EMAIL', 'info@honeynutsell.com'),
            'company_address'   => env('COMPANY_ADDRESS', '123 Main Road, Dhaka, Bangladesh'),
            'company_address_bn'=> env('COMPANY_ADDRESS_BN', '১২৩ মেইন রোড, ঢাকা, বাংলাদেশ'),
        ];

        $policy = PaymentSetting::where('group', 'policy')->active()->orderBy('sort_order')->get();

        $pdf = \PDF::loadView('invoices.payment-slip', compact('order', 'siteSettings', 'policy'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('invoice-'.$order->order_number.'.pdf');
    }
}
