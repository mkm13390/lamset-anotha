<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إتلاف وإهلاك المخزون</title>

    <style>
        *{box-sizing:border-box}
        body{
            margin:0;
            font-family:Arial,"Segoe UI",sans-serif;
            background:#f4f5f7;
            color:#171717
        }
        .wrap{width:min(1180px,94%);margin:26px auto 60px}
        .top{
            display:flex;
            justify-content:space-between;
            gap:12px;
            align-items:center;
            flex-wrap:wrap;
            margin-bottom:18px
        }
        h1,h2,h3{margin-top:0}
        .back{color:#e21b23;text-decoration:none;font-weight:700}
        .muted{color:#777;font-size:13px}
        .card{
            background:#fff;
            border:1px solid #e3e5e8;
            border-radius:14px;
            padding:18px;
            margin-bottom:18px
        }
        .grid{
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:14px
        }
        .field{display:flex;flex-direction:column;gap:6px}
        .full{grid-column:1/-1}
        label{font-size:13px;font-weight:700}
        select,input,textarea{
            width:100%;
            border:1px solid #d7d9dd;
            border-radius:9px;
            padding:11px;
            background:#fff;
            font:inherit
        }
        textarea{min-height:90px;resize:vertical}
        .btn{
            margin-top:16px;
            border:0;
            border-radius:9px;
            padding:12px 18px;
            background:#171717;
            color:#fff;
            font-weight:700;
            cursor:pointer
        }
        .notice{
            background:#eaf8ee;
            border:1px solid #bfe5ca;
            color:#12652a;
            padding:12px;
            border-radius:10px;
            margin-bottom:15px
        }
        .notice.error{
            background:#fff0f0;
            border-color:#f2bcbc;
            color:#9f1717
        }
        .table-wrap{overflow:auto}
        table{width:100%;border-collapse:collapse;min-width:850px}
        th,td{
            padding:11px;
            border-bottom:1px solid #e6e7e9;
            text-align:start;
            font-size:12px
        }
        th{background:#f7f7f8;color:#62666d}
        .badge{
            display:inline-block;
            background:#fff0f0;
            color:#c71920;
            border-radius:999px;
            padding:5px 9px;
            font-weight:700
        }
        @media(max-width:700px){
            .grid{grid-template-columns:1fr}
            .full{grid-column:auto}
        }
    </style>
</head>

<body>
<div class="wrap">

    <div class="top">
        <div>
            <a class="back" href="{{ route('admin.inventory.index') }}">
                ← العودة للمخزون
            </a>

            <h1 style="margin-top:12px">إتلاف وإهلاك المخزون</h1>

            <div class="muted">
                تسجيل التالف والهالك بشكل مستقل مع حفظ سجل لكل عملية.
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="notice">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="notice error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="card">
        <h3>تسجيل عملية إتلاف جديدة</h3>

        <form
            method="POST"
            action="{{ route('admin.inventory.damaged.store') }}"
            onsubmit="return confirm('تأكيد تسجيل هذه الكمية كتالف/هالك؟')"
        >
            @csrf

            <div class="grid">

                <div class="field full">
                    <label>المخزن والمنتج</label>

                    <select name="stock_id" required>
                        <option value="">اختر الصنف</option>

                        @foreach($stocks as $stock)
                            @php
                                $available = $stock->available_quantity;
                            @endphp

                            @if($available > 0)
                                <option
                                    value="{{ $stock->id }}"
                                    @selected(old('stock_id') == $stock->id)
                                >
                                    {{ $stock->warehouse->name ?? 'مخزن' }}
                                    |
                                    {{ $stock->variant->product->name_ar ?? 'منتج' }}

                                    @if($stock->variant->color_name_ar)
                                        - {{ $stock->variant->color_name_ar }}
                                    @endif

                                    @if($stock->variant->size)
                                        - مقاس {{ $stock->variant->size }}
                                    @endif

                                    @if($stock->variant->sku)
                                        [{{ $stock->variant->sku }}]
                                    @endif

                                    | المتاح: {{ $available }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>الكمية</label>

                    <input
                        type="number"
                        name="quantity"
                        min="1"
                        value="{{ old('quantity', 1) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label>سبب الإتلاف / الإهلاك</label>

                    <select name="reason" required>
                        <option value="damaged">تالف</option>
                        <option value="broken">كسر أو تلف مادي</option>
                        <option value="expired">منتهي الصلاحية</option>
                        <option value="defective">عيب في المنتج</option>
                        <option value="other">سبب آخر</option>
                    </select>
                </div>

                <div class="field full">
                    <label>ملاحظات</label>

                    <textarea
                        name="notes"
                        placeholder="مثال: تلف أثناء النقل أو عيب تصنيع..."
                    >{{ old('notes') }}</textarea>
                </div>

            </div>

            <button class="btn" type="submit">
                تسجيل الإتلاف
            </button>
        </form>
    </section>

    <section class="card">
        <h3>سجل عمليات الإتلاف</h3>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>المنتج</th>
                    <th>SKU</th>
                    <th>الكمية</th>
                    <th>المخزن</th>
                    <th>السبب / الملاحظات</th>
                    <th>المستخدم</th>
                </tr>
                </thead>

                <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>
                            {{ optional($movement->created_at)->format('Y-m-d H:i') }}
                        </td>

                        <td>
                            <strong>
                                {{ $movement->variant->product->name_ar ?? 'منتج' }}
                            </strong>

                            <div class="muted">
                                {{ $movement->variant->color_name_ar ?? '' }}

                                @if($movement->variant->size)
                                    / {{ $movement->variant->size }}
                                @endif
                            </div>
                        </td>

                        <td>
                            {{ $movement->variant->sku ?? '—' }}
                        </td>

                        <td>
                            <span class="badge">
                                {{ $movement->quantity }}
                            </span>
                        </td>

                        <td>
                            {{ $movement->reference ?? '—' }}
                        </td>

                        <td>
                            {{ $movement->notes ?? '—' }}
                        </td>

                        <td>
                            {{ $movement->user_id ? '#'.$movement->user_id : '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:35px;color:#777">
                            لا توجد عمليات إتلاف مسجلة حتى الآن.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
</body>
</html>
