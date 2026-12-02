<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicOrderTrackingController extends Controller
{
    public function index(): View
    {
        return view('order-tracking', [
            'order' => null,
        ]);
    }

    public function track(Request $request): View
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $order = Order::query()
            ->with(['shipments.carrier', 'shipments.events'])
            ->where('order_number', trim($validated['order_number']))
            ->first();

        if (! $order || ! $this->phonesMatch((string) $order->phone, $validated['phone'])) {
            return view('order-tracking', [
                'order' => null,
            ])->withErrors([
                'tracking' => 'لم يتم العثور على طلب مطابق لرقم الطلب ورقم الهاتف.',
            ]);
        }

        return view('order-tracking', compact('order'));
    }

    private function phonesMatch(string $a, string $b): bool
    {
        $a = $this->normalizePhone($a);
        $b = $this->normalizePhone($b);

        if ($a === '' || $b === '') {
            return false;
        }

        if ($a === $b) {
            return true;
        }

        return strlen($a) >= 8
            && strlen($b) >= 8
            && substr($a, -8) === substr($b, -8);
    }

    private function normalizePhone(string $phone): string
    {
        $phone = str_replace(
            ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'],
            ['0','1','2','3','4','5','6','7','8','9'],
            $phone
        );

        return preg_replace('/\D+/', '', $phone) ?: '';
    }
}
