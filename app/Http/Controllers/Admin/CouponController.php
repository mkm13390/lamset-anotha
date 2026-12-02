<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::with(['excludedProducts', 'excludedVariants', 'assignedUser'])->latest()->get();
        $products = Product::orderBy('name_ar')->get(['id', 'name_ar', 'name_en']);
        $variants = ProductVariant::with('product')->where('is_active', true)->orderBy('sku')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get(['id', 'name', 'email', 'phone']);
        return view('admin.coupons.index', compact('coupons', 'products', 'variants', 'customers'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $coupon = Coupon::create($this->payload($request, $data));
        $coupon->excludedProducts()->sync($data['excluded_products'] ?? []);
        $coupon->excludedVariants()->sync($data['excluded_variants'] ?? []);
        return redirect()->route('admin.coupons.index')->with('success', 'تم إنشاء الكوبون بنجاح.');
    }

    public function update(Request $request, Coupon $coupon)
    {
        $data = $this->validated($request, $coupon);
        $coupon->update($this->payload($request, $data, $coupon));
        $coupon->excludedProducts()->sync($data['excluded_products'] ?? []);
        $coupon->excludedVariants()->sync($data['excluded_variants'] ?? []);
        return redirect()->route('admin.coupons.index')->with('success', 'تم تحديث الكوبون بنجاح.');
    }

    private function validated(Request $request, ?Coupon $coupon = null): array
    {
        $data = $request->validate([
            'code' => ['required','string','max:50','alpha_dash',Rule::unique('coupons','code')->ignore($coupon?->id)],
            'name' => ['nullable','string','max:120'],
            'discount_type' => ['required',Rule::in(['percentage','fixed'])],
            'discount_value' => ['required','numeric','gt:0'],
            'minimum_order_amount' => ['nullable','numeric','min:0'],
            'starts_at' => ['nullable','date'],
            'ends_at' => ['nullable','date','after_or_equal:starts_at'],
            'is_active' => ['nullable','boolean'],
            // Customer assignment is optional: an unassigned coupon is public.
            'visibility' => ['required', Rule::in(['public', 'private'])],
            'assigned_user_id' => ['nullable','integer','exists:users,id'],
            'excluded_products' => ['nullable','array'],
            'excluded_products.*' => ['integer','exists:products,id'],
            'excluded_variants' => ['nullable','array'],
            'excluded_variants.*' => ['integer','exists:product_variants,id'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);
        if ($data['discount_type'] === 'percentage' && (float)$data['discount_value'] > 100) {
            throw \Illuminate\Validation\ValidationException::withMessages(['discount_value' => 'قيمة الخصم لا يمكن أن تتجاوز 100%.']);
        }
        if (!empty($data['assigned_user_id']) && User::whereKey($data['assigned_user_id'])->where('role','customer')->doesntExist()) {
            throw \Illuminate\Validation\ValidationException::withMessages(['assigned_user_id' => 'الحساب المحدد ليس حساب عميل.']);
        }
        return $data;
    }

    private function payload(Request $request, array $data, ?Coupon $coupon = null): array
    {
        return [
            'code' => strtoupper(trim($data['code'])), 'name' => $data['name'] ?? null,
            'discount_type' => $data['discount_type'], 'discount_value' => $data['discount_value'],
            'minimum_order_amount' => $data['minimum_order_amount'] ?? 0,
            'starts_at' => $data['starts_at'] ?? null, 'ends_at' => $data['ends_at'] ?? null,
            'image_path' => $request->hasFile('image') ? $request->file('image')->store('coupons','public') : $coupon?->image_path,
            'is_active' => $request->boolean('is_active'),
            // Visibility is independent from optional customer assignment.
            'visibility' => $data['visibility'],
            'assigned_user_id' => $data['assigned_user_id'] ?? null,
        ];
    }

    public function toggle(Coupon $coupon)
    {
        $coupon->update(['is_active' => !$coupon->is_active]);
        return back()->with('success', 'تم تحديث حالة الكوبون.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('success', 'تم حذف الكوبون.');
    }
}
