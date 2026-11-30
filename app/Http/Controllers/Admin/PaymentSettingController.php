<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;

class PaymentSettingController extends Controller
{
    public function index()
    {
        $settings = PaymentSetting::orderBy('group')->orderBy('sort_order')->get();
        $grouped = $settings->groupBy('group');

        return view('admin.payment-settings.index', compact('grouped'));
    }

    public function edit(PaymentSetting $paymentSetting)
    {
        return view('admin.payment-settings.edit', compact('paymentSetting'));
    }

    public function update(Request $request, PaymentSetting $paymentSetting)
    {
        $validated = $request->validate([
            'label_en'          => 'required|string|max:120',
            'label_bn'          => 'required|string|max:120',
            'value'             => 'nullable|string|max:2000',
            'instructions_en'   => 'nullable|string|max:5000',
            'instructions_bn'   => 'nullable|string|max:5000',
            'is_active'         => 'nullable|boolean',
            'sort_order'        => 'nullable|integer|min:0',
        ]);

        $data = $validated;
        $data['is_active'] = $request->boolean('is_active', false);
        $data['sort_order'] = $validated['sort_order'] ?? 0;

        $paymentSetting->update($data);

        return redirect()->route('admin.payment-settings.index')
            ->with('success', __('messages.payment_setting_updated'));
    }

    public function create()
    {
        return view('admin.payment-settings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'key'               => 'required|string|max:80|unique:payment_settings,key',
            'label_en'          => 'required|string|max:120',
            'label_bn'          => 'required|string|max:120',
            'value'             => 'nullable|string|max:2000',
            'instructions_en'   => 'nullable|string|max:5000',
            'instructions_bn'   => 'nullable|string|max:5000',
            'group'             => 'required|string|max:60',
            'is_active'         => 'nullable|boolean',
            'sort_order'        => 'nullable|integer|min:0',
        ]);

        $data = $validated;
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $validated['sort_order'] ?? 0;

        PaymentSetting::create($data);

        return redirect()->route('admin.payment-settings.index')
            ->with('success', __('messages.payment_setting_created'));
    }

    public function destroy(PaymentSetting $paymentSetting)
    {
        $paymentSetting->delete();
        return redirect()->route('admin.payment-settings.index')
            ->with('success', __('messages.payment_setting_deleted'));
    }
}
