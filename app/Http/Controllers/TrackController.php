<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    /**
     * Show the public tracking form
     */
    public function index()
    {
        return view('track.index');
    }

    /**
     * Process tracking form — show order status
     */
    public function track(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string|max:30',
            'phone'        => 'required|string|max:20',
        ]);

        $order = Order::with('items')
            ->where('order_number', $request->order_number)
            ->where('customer_phone', $request->phone)
            ->first();

        if (!$order) {
            return back()
                ->withInput($request->only('order_number', 'phone'))
                ->with('error', __('messages.track_not_found'));
        }

        return view('track.result', compact('order'));
    }
}
