<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>العينات</title>
    <style>
        body{font-family:Tahoma,Arial,sans-serif;background:#f5f5f5;margin:0;padding:20px;color:#222}
        .container{max-width:1200px;margin:auto}
        .topbar{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:20px;flex-wrap:wrap}
        .card{background:#fff;border-radius:12px;padding:18px;margin-bottom:20px;box-shadow:0 2px 10px rgba(0,0,0,.06)}
        .back-btn,.submit-btn{background:#111;color:#fff;border:0;padding:10px 16px;border-radius:8px;text-decoration:none;cursor:pointer}
        .success{background:#e8f7ed;color:#176b32;padding:12px;border-radius:8px;margin-bottom:15px}
        .errors{background:#fdeaea;color:#9b1c1c;padding:12px;border-radius:8px;margin-bottom:15px}
        .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
        .field-full{grid-column:1/-1}
        label{display:block;font-weight:bold;margin-bottom:6px}
        select,input,textarea{width:100%;box-sizing:border-box;padding:10px;border:1px solid #ccc;border-radius:8px;background:#fff}
        textarea{min-height:90px}
        table{width:100%;border-collapse:collapse;margin-top:10px}
        th,td{padding:10px;border-bottom:1px solid #e5e5e5;text-align:right}
        th{background:#f0f0f0}
        @media(max-width:768px){body{padding:10px}.form-grid{grid-template-columns:1fr}.field-full{grid-column:auto}.table-wrap{overflow-x:auto}table{min-width:800px}}
    </style>
</head>
<body>
<div class="container">

    <div class="topbar">
        <h1>العينات</h1>
        <a href="{{ route('admin.inventory.stock.management') }}" class="back-btn">الرجوع لإدارة المخزون</a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="errors">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <h2>صرف أو إرجاع عينة</h2>

        <form method="POST" action="{{ route('admin.inventory.samples.store') }}">
            @csrf

            <div class="form-grid">

                <div class="field-full">
                    <label>المنتج / المتغير / المخزن</label>

                    <select name="stock_id" required>
                        <option value="">اختر المنتج</option>

                        @foreach($stocks as $stock)
                            @php
                                $available = max(
                                    (int)$stock->quantity
                                    - (int)$stock->reserved_quantity
                                    - (int)$stock->damaged_quantity
                                    - (int)$stock->sample_quantity,
                                    0
                                );

                                $variantText = collect([
                                    $stock->variant->color_name_ar ?? null,
                                    $stock->variant->size ?? null,
                                ])->filter()->implode(' / ');
                            @endphp

                            <option value="{{ $stock->id }}">
                                {{ $stock->variant->product->name_ar ?? 'منتج' }}
                                @if($variantText) - {{ $variantText }} @endif
                                - {{ $stock->warehouse->name ?? 'مخزن' }}
                                | المتاح: {{ $available }}
                                | العينات: {{ $stock->sample_quantity }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>نوع الحركة</label>
                    <select name="action" required>
                        <option value="issue">صرف عينة</option>
                        <option value="return">إرجاع عينة</option>
                    </select>
                </div>

                <div>
                    <label>الكمية</label>
                    <input type="number" name="quantity" min="1" value="1" required>
                </div>

                <div class="field-full">
                    <label>ملاحظات</label>
                    <textarea name="notes" placeholder="مثال: عينة لعميلة أو للتصوير"></textarea>
                </div>

                <div class="field-full">
                    <button type="submit" class="submit-btn">حفظ حركة العينة</button>
                </div>

            </div>
        </form>
    </div>

    <div class="card">
        <h2>سجل العينات</h2>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>المنتج</th>
                    <th>SKU</th>
                    <th>الكمية</th>
                    <th>قبل</th>
                    <th>بعد</th>
                    <th>المرجع</th>
                    <th>الملاحظات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ optional($movement->created_at)->format('Y-m-d H:i') }}</td>
                        <td>{{ $movement->variant->product->name_ar ?? '-' }}</td>
                        <td>{{ $movement->variant->sku ?? '-' }}</td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->quantity_before }}</td>
                        <td>{{ $movement->quantity_after }}</td>
                        <td>{{ $movement->reference ?? '-' }}</td>
                        <td>{{ $movement->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">لا توجد حركات عينات حتى الآن.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
BLADEmkdir -p resources/views/admin/inventory/samples && cat > resources/views/admin/inventory/samples/index.blade.php <<'BLADE'
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>العينات</title>
    <style>
        body{font-family:Tahoma,Arial,sans-serif;background:#f5f5f5;margin:0;padding:20px;color:#222}
        .container{max-width:1200px;margin:auto}
        .topbar{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:20px;flex-wrap:wrap}
        .card{background:#fff;border-radius:12px;padding:18px;margin-bottom:20px;box-shadow:0 2px 10px rgba(0,0,0,.06)}
        .back-btn,.submit-btn{background:#111;color:#fff;border:0;padding:10px 16px;border-radius:8px;text-decoration:none;cursor:pointer}
        .success{background:#e8f7ed;color:#176b32;padding:12px;border-radius:8px;margin-bottom:15px}
        .errors{background:#fdeaea;color:#9b1c1c;padding:12px;border-radius:8px;margin-bottom:15px}
        .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
        .field-full{grid-column:1/-1}
        label{display:block;font-weight:bold;margin-bottom:6px}
        select,input,textarea{width:100%;box-sizing:border-box;padding:10px;border:1px solid #ccc;border-radius:8px;background:#fff}
        textarea{min-height:90px}
        table{width:100%;border-collapse:collapse;margin-top:10px}
        th,td{padding:10px;border-bottom:1px solid #e5e5e5;text-align:right}
        th{background:#f0f0f0}
        @media(max-width:768px){body{padding:10px}.form-grid{grid-template-columns:1fr}.field-full{grid-column:auto}.table-wrap{overflow-x:auto}table{min-width:800px}}
    </style>
</head>
<body>
<div class="container">

    <div class="topbar">
        <h1>العينات</h1>
        <a href="{{ route('admin.inventory.stock.management') }}" class="back-btn">الرجوع لإدارة المخزون</a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="errors">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <h2>صرف أو إرجاع عينة</h2>

        <form method="POST" action="{{ route('admin.inventory.samples.store') }}">
            @csrf

            <div class="form-grid">

                <div class="field-full">
                    <label>المنتج / المتغير / المخزن</label>

                    <select name="stock_id" required>
                        <option value="">اختر المنتج</option>

                        @foreach($stocks as $stock)
                            @php
                                $available = max(
                                    (int)$stock->quantity
                                    - (int)$stock->reserved_quantity
                                    - (int)$stock->damaged_quantity
                                    - (int)$stock->sample_quantity,
                                    0
                                );

                                $variantText = collect([
                                    $stock->variant->color_name_ar ?? null,
                                    $stock->variant->size ?? null,
                                ])->filter()->implode(' / ');
                            @endphp

                            <option value="{{ $stock->id }}">
                                {{ $stock->variant->product->name_ar ?? 'منتج' }}
                                @if($variantText) - {{ $variantText }} @endif
                                - {{ $stock->warehouse->name ?? 'مخزن' }}
                                | المتاح: {{ $available }}
                                | العينات: {{ $stock->sample_quantity }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>نوع الحركة</label>
                    <select name="action" required>
                        <option value="issue">صرف عينة</option>
                        <option value="return">إرجاع عينة</option>
                    </select>
                </div>

                <div>
                    <label>الكمية</label>
                    <input type="number" name="quantity" min="1" value="1" required>
                </div>

                <div class="field-full">
                    <label>ملاحظات</label>
                    <textarea name="notes" placeholder="مثال: عينة لعميلة أو للتصوير"></textarea>
                </div>

                <div class="field-full">
                    <button type="submit" class="submit-btn">حفظ حركة العينة</button>
                </div>

            </div>
        </form>
    </div>

    <div class="card">
        <h2>سجل العينات</h2>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>المنتج</th>
                    <th>SKU</th>
                    <th>الكمية</th>
                    <th>قبل</th>
                    <th>بعد</th>
                    <th>المرجع</th>
                    <th>الملاحظات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ optional($movement->created_at)->format('Y-m-d H:i') }}</td>
                        <td>{{ $movement->variant->product->name_ar ?? '-' }}</td>
                        <td>{{ $movement->variant->sku ?? '-' }}</td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->quantity_before }}</td>
                        <td>{{ $movement->quantity_after }}</td>
                        <td>{{ $movement->reference ?? '-' }}</td>
                        <td>{{ $movement->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">لا توجد حركات عينات حتى الآن.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
