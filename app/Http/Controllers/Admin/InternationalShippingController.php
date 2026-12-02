<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternationalShippingRate;
use Illuminate\Http\Request;

class InternationalShippingController extends Controller
{
    public function index()
    {
        $rates = InternationalShippingRate::orderBy('sort_order')->orderBy('weight_from')->get();
        return view('admin.international-shipping.index', compact('rates'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'rates' => ['nullable', 'array', 'max:50'],
            'rates.*.id' => ['nullable', 'integer'],
            'rates.*.label' => ['nullable', 'string', 'max:120'],
            'rates.*.weight_from' => ['required', 'numeric', 'min:0'],
            'rates.*.weight_to' => ['required', 'numeric', 'gte:rates.*.weight_from'],
            'rates.*.price' => ['required', 'numeric', 'min:0'],
            'rates.*.is_active' => ['nullable', 'boolean'],
            'rates.*.sort_order' => ['nullable', 'integer'],
        ]);

        $keptIds = [];
        foreach ($data['rates'] ?? [] as $index => $row) {
            $rate = InternationalShippingRate::updateOrCreate(
                ['id' => $row['id'] ?? null],
                [
                    'label' => $row['label'] ?? null,
                    'weight_from' => $row['weight_from'],
                    'weight_to' => $row['weight_to'],
                    'price' => $row['price'],
                    'is_active' => $request->boolean("rates.$index.is_active"),
                    'sort_order' => $row['sort_order'] ?? $index,
                ]
            );
            $keptIds[] = $rate->id;
        }

        InternationalShippingRate::whereNotIn('id', $keptIds)->delete();

        return back()->with('success', 'تم حفظ أسعار الشحن الدولي.');
    }
}
