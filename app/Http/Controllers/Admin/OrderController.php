<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdatedMail;
use App\Mail\PaymentRejectedMail;
use App\Mail\PaymentVerifiedMail;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items')->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($paymentStatus = $request->get('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }
        if ($search = $request->get('q')) {
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('transaction_id', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'user', 'verifier');
        return view('admin.orders.show', compact('order'));
    }

    public function verifyPayment(Request $request, Order $order)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:500',
        ]);

        $order->update([
            'payment_status' => 'verified',
            'status'         => 'confirmed',
            'verified_at'    => now(),
            'verified_by'    => auth()->id(),
            'admin_note'     => $request->admin_note,
        ]);

        // Send email notification to customer (if email exists)
        if ($order->customer_email) {
            try {
                Mail::to($order->customer_email)->send(new PaymentVerifiedMail($order));
            } catch (\Throwable $e) {
                // log error but don't break verification
                \Log::error('Failed to send payment verified email: '.$e->getMessage());
            }
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', __('messages.payment_verified'));
    }

    public function rejectPayment(Request $request, Order $order)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500',
        ]);

        // Restore stock
        foreach ($order->items as $item) {
            if ($item->product_id) {
                \App\Models\Product::where('id', $item->product_id)
                    ->increment('stock', $item->quantity);
            }
        }

        $order->update([
            'payment_status' => 'rejected',
            'status'         => 'cancelled',
            'verified_at'    => now(),
            'verified_by'    => auth()->id(),
            'admin_note'     => $request->admin_note,
        ]);

        // Send rejection email
        if ($order->customer_email) {
            try {
                Mail::to($order->customer_email)->send(new PaymentRejectedMail($order));
            } catch (\Throwable $e) {
                \Log::error('Failed to send payment rejected email: '.$e->getMessage());
            }
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', __('messages.payment_rejected'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
        ]);

        $oldStatus = $order->status;

        $order->update(['status' => $request->status]);

        // Send status update email (only if status actually changed)
        if ($oldStatus !== $request->status && $order->customer_email) {
            try {
                Mail::to($order->customer_email)->send(new OrderStatusUpdatedMail($order, $oldStatus));
            } catch (\Throwable $e) {
                \Log::error('Failed to send status update email: '.$e->getMessage());
            }
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', __('messages.order_status_updated'));
    }
}
