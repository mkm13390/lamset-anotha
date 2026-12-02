@php
    $shapeLabels = [
        'pill' => 'كبسولة',
        'rounded' => 'مستطيل ناعم',
        'square' => 'مربع',
        'corner' => 'شريط زاوية',
        'ribbon' => 'شريط مزخرف',
        'slanted' => 'مائل',
        'hexagon' => 'سداسي',
        'burst' => 'انفجاري / نجمي',
        'ticket' => 'تذكرة',
        'outline' => 'إطار فقط',
    ];

    $typeLabels = [
        'manual' => 'يدوي',
        'new' => 'جديد تلقائي',
        'sold_out' => 'نفد المخزون تلقائي',
        'low_stock' => 'مخزون منخفض تلقائي',
        'sale' => 'تخفيض تلقائي',
        'featured' => 'مميز',
    ];

    $positionLabels = [
        'top_right' => 'أعلى يمين',
        'top_left' => 'أعلى يسار',
        'bottom_right' => 'أسفل يمين',
        'bottom_left' => 'أسفل يسار',
    ];
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>إدارة وسوم المنتجات</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:Arial,"Segoe UI",sans-serif;
    background:#f4f5f7;
    color:#171717
}
a{text-decoration:none;color:inherit}
button,input,select{font:inherit}

.wrap{
    width:min(1250px,94%);
    margin:25px auto 70px
}

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:20px
}

.top h1{
    margin:5px 0
}

.back{
    color:#e21b23
}

.card{
    background:#fff;
    border:1px solid #e2e4e7;
    border-radius:16px;
    padding:18px;
    margin-bottom:16px
}

.notice{
    padding:12px;
    border-radius:10px;
    margin-bottom:14px
}

.success{
    background:#e9f8ef;
    color:#147344
}

.error{
    background:#fff0f0;
    color:#a51c1c
}

.grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:12px
}

.field.full{
    grid-column:1/-1
}

.field label{
    display:block;
    font-size:12px;
    margin-bottom:6px;
    color:#666
}

.field input,
.field select{
    width:100%;
    height:43px;
    padding:0 10px;
    border:1px solid #ddd;
    border-radius:9px;
    background:#fff
}

.checks{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
    margin-top:12px
}

.checks label{
    display:flex;
    gap:6px;
    align-items:center
}

.btn{
    border:0;
    border-radius:9px;
    padding:11px 16px;
    background:#e21b23;
    color:#fff;
    cursor:pointer;
    font-weight:700
}

.btn.dark{
    background:#171717
}

.btn.gray{
    background:#777
}

.badges{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:12px
}

.badge-card{
    border:1px solid #e3e3e3;
    border-radius:14px;
    padding:14px
}

.preview{
    min-height:65px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f6f6f7;
    border-radius:11px;
    margin-bottom:12px
}

.tag{
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:7px 12px;
    font-size:12px;
    font-weight:800
}

.tag.pill{
    border-radius:999px
}

.tag.rounded{
    border-radius:8px
}

.tag.square{
    border-radius:0
}

.tag.corner{
    border-radius:0 0 0 14px
}

.tag.ribbon{
    border-radius:4px;
    padding-inline:19px;
    clip-path:polygon(0 0,100% 0,91% 50%,100% 100%,0 100%,9% 50%)
}

.tag.slanted{
    border-radius:4px;
    padding-inline:17px;
    clip-path:polygon(9% 0,100% 0,91% 100%,0 100%)
}

.tag.hexagon{
    padding-inline:19px;
    clip-path:polygon(10% 0,90% 0,100% 50%,90% 100%,10% 100%,0 50%)
}

.tag.burst{
    min-width:82px;
    min-height:58px;
    justify-content:center;
    padding:13px;
    text-align:center;
    clip-path:polygon(50% 0,61% 18%,79% 7%,82% 29%,100% 34%,86% 50%,100% 66%,82% 71%,79% 93%,61% 82%,50% 100%,39% 82%,21% 93%,18% 71%,0 66%,14% 50%,0 34%,18% 29%,21% 7%,39% 18%)
}

.tag.ticket{
    border-radius:7px;
    padding-inline:17px;
    clip-path:polygon(0 0,100% 0,100% 35%,94% 50%,100% 65%,100% 100%,0 100%,0 65%,6% 50%,0 35%)
}

.tag.outline{
    border:2px solid currentColor;
    border-radius:10px;
    background:transparent!important
}

.live-preview{
    display:grid;
    grid-template-columns:minmax(0,1fr) auto;
    gap:12px;
    align-items:center;
    padding:12px;
    margin:12px 0 18px;
    border:1px dashed #d6d8dc;
    border-radius:12px;
    background:#fafafa
}

.live-preview .preview{
    margin:0;
    min-height:78px;
    background:#fff
}

.live-preview small,
.field-hint{
    color:#777;
    font-size:11px
}

.meta{
    display:grid;
    gap:5px;
    font-size:12px;
    color:#666;
    margin-bottom:10px
}

.mini-form{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:7px
}

.mini-form input,
.mini-form select{
    width:100%;
    height:38px;
    border:1px solid #ddd;
    border-radius:8px;
    padding:0 8px
}

.mini-form .full{
    grid-column:1/-1
}

.assign-grid{
    display:grid;
    grid-template-columns:1fr 1fr 1fr 1fr 1fr auto;
    gap:9px;
    align-items:end
}

.assign-grid input,
.assign-grid select{
    width:100%;
    height:43px;
    border:1px solid #ddd;
    border-radius:9px;
    padding:0 9px
}

.table-wrap{
    overflow:auto
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:850px
}

th,td{
    padding:11px;
    border-bottom:1px solid #eee;
    text-align:right;
    font-size:12px
}

th{
    background:#f7f7f8;
    color:#666
}

.status-on{
    color:#128044;
    font-weight:700
}

.status-off{
    color:#b42318;
    font-weight:700
}

@media(max-width:900px){
    .grid{
        grid-template-columns:1fr 1fr
    }

    .badges{
        grid-template-columns:1fr 1fr
    }

    .assign-grid{
        grid-template-columns:1fr 1fr
    }
}

@media(max-width:600px){
    .grid,
    .badges,
    .assign-grid{
        grid-template-columns:1fr
    }

    .live-preview{
        grid-template-columns:1fr;
        text-align:center
    }

    .btn{
        min-height:46px;
        width:100%
    }
}
</style>
</head>

<body>

<div class="wrap">

    <div class="top">
        <div>
            <a class="back"
               href="{{ route('admin.dashboard') }}">
                ← لوحة التحكم
            </a>

            <h1>🏷 إدارة وسوم المنتجات</h1>

            <div style="color:#777">
                أنشئ أي وسم تريد، ثم ضعه على منتج أو خيار معين.
            </div>
        </div>
    </div>


    @if(session('success'))
        <div class="notice success">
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

        <h3>➕ إنشاء وسم جديد</h3>

        <div class="live-preview">
            <div class="preview">
                <span
                    class="tag pill"
                    id="liveBadgePreview"
                    style="background:#e21b23;color:#ffffff"
                >
                    <span id="liveBadgeIcon">🏷</span>
                    <span id="liveBadgeName">معاينة الوسم</span>
                </span>
            </div>
            <small>تتغير المعاينة مباشرة أثناء تعبئة الحقول.</small>
        </div>

        <form
            method="POST"
            action="{{ route('admin.product-badges.store') }}"
        >
            @csrf

            <div class="grid">

                <div class="field">
                    <label>اسم الوسم بالعربي</label>
                    <input
                        name="name_ar"
                        id="badgeNameAr"
                        placeholder="مثال: جديد"
                        required
                    >
                </div>

                <div class="field">
                    <label>الاسم بالإنجليزي</label>
                    <input
                        name="name_en"
                        placeholder="NEW"
                    >
                </div>

                <div class="field">
                    <label>أيقونة اختيارية</label>
                    <input
                        name="icon"
                        id="badgeIcon"
                        placeholder="✨ أو 🔥"
                    >
                </div>

                <div class="field">
                    <label>نوع الوسم</label>
                    <select name="type">
                        <option value="manual">
                            يدوي
                        </option>
                        <option value="new">
                            جديد تلقائي
                        </option>
                        <option value="sold_out">
                            نفد المخزون تلقائي
                        </option>
                        <option value="low_stock">
                            مخزون منخفض تلقائي
                        </option>
                        <option value="sale">
                            تخفيض تلقائي
                        </option>
                        <option value="featured">
                            مميز
                        </option>
                    </select>
                </div>

                <div class="field">
                    <label>لون الخلفية</label>
                    <input
                        type="color"
                        name="background_color"
                        id="badgeBackgroundColor"
                        value="#e21b23"
                    >
                </div>

                <div class="field">
                    <label>لون النص</label>
                    <input
                        type="color"
                        name="text_color"
                        id="badgeTextColor"
                        value="#ffffff"
                    >
                </div>

                <div class="field">
                    <label>الشكل</label>
                    <select name="shape" id="badgeShape">
                        @foreach($shapeLabels as $shapeValue => $shapeLabel)
                            <option value="{{ $shapeValue }}">
                                {{ $shapeLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>المكان</label>
                    <select name="position">
                        <option value="top_right">
                            أعلى يمين
                        </option>
                        <option value="top_left">
                            أعلى يسار
                        </option>
                        <option value="bottom_right">
                            أسفل يمين
                        </option>
                        <option value="bottom_left">
                            أسفل يسار
                        </option>
                    </select>
                </div>

                <div class="field">
                    <label>حد المخزون</label>
                    <input
                        type="number"
                        name="threshold"
                        min="0"
                        placeholder="مثال 3"
                    >
                </div>

                <div class="field">
                    <label>الأولوية</label>
                    <input
                        type="number"
                        name="priority"
                        min="0"
                        value="0"
                    >
                </div>

            </div>

            <div class="checks">
                <label>
                    <input
                        type="checkbox"
                        name="show_on_card"
                        value="1"
                        checked
                    >
                    يظهر على بطاقة المنتج
                </label>

                <label>
                    <input
                        type="checkbox"
                        name="show_on_product"
                        value="1"
                        checked
                    >
                    يظهر داخل صفحة المنتج
                </label>
            </div>

            <br>

            <button class="btn" type="submit">
                إنشاء الوسم
            </button>

        </form>

    </section>


    <section class="card">

        <h3>🎨 الوسوم الحالية</h3>

        <br>

        <div class="badges">

        @forelse($badges as $badge)

            <div class="badge-card">

                <div class="preview">

                    <span
                        class="tag {{ $badge->shape }}"
                        style="
                            background:{{ $badge->background_color }};
                            color:{{ $badge->text_color }};
                        "
                    >
                        @if($badge->icon)
                            {{ $badge->icon }}
                        @endif

                        {{ $badge->name_ar }}
                    </span>

                </div>

                <div class="meta">
                    <div>
                        النوع:
                        <strong>{{ $typeLabels[$badge->type] ?? $badge->type }}</strong>
                    </div>

                    <div>
                        الأولوية:
                        {{ $badge->priority }}
                    </div>

                    <div>
                        الحالة:
                        <span class="{{ $badge->is_active ? 'status-on' : 'status-off' }}">
                            {{ $badge->is_active ? 'فعال' : 'متوقف' }}
                        </span>
                    </div>
                </div>


                <form
                    class="mini-form"
                    method="POST"
                    action="{{ route('admin.product-badges.update', $badge) }}"
                >
                    @csrf
                    @method('PUT')

                    <input
                        name="name_ar"
                        value="{{ $badge->name_ar }}"
                        required
                    >

                    <input
                        name="name_en"
                        value="{{ $badge->name_en }}"
                        placeholder="English"
                    >

                    <input
                        name="icon"
                        value="{{ $badge->icon }}"
                        placeholder="✨"
                    >

                    <select name="type">
                        @foreach($typeLabels as $type => $typeLabel)
                            <option
                                value="{{ $type }}"
                                @selected($badge->type === $type)
                            >
                                {{ $typeLabel }}
                            </option>
                        @endforeach
                    </select>

                    <input
                        type="color"
                        name="background_color"
                        value="{{ $badge->background_color }}"
                    >

                    <input
                        type="color"
                        name="text_color"
                        value="{{ $badge->text_color }}"
                    >

                    <select name="shape">
                        @foreach($shapeLabels as $shape => $shapeLabel)
                            <option
                                value="{{ $shape }}"
                                @selected($badge->shape === $shape)
                            >
                                {{ $shapeLabel }}
                            </option>
                        @endforeach
                    </select>

                    <select name="position">
                        @foreach($positionLabels as $position => $positionLabel)
                            <option
                                value="{{ $position }}"
                                @selected($badge->position === $position)
                            >
                                {{ $positionLabel }}
                            </option>
                        @endforeach
                    </select>

                    <input
                        type="number"
                        name="threshold"
                        value="{{ $badge->threshold }}"
                        min="0"
                        placeholder="حد المخزون"
                    >

                    <input
                        type="number"
                        name="priority"
                        value="{{ $badge->priority }}"
                        min="0"
                    >

                    <label>
                        <input
                            type="checkbox"
                            name="show_on_card"
                            value="1"
                            @checked($badge->show_on_card)
                        >
                        البطاقة
                    </label>

                    <label>
                        <input
                            type="checkbox"
                            name="show_on_product"
                            value="1"
                            @checked($badge->show_on_product)
                        >
                        صفحة المنتج
                    </label>

                    <button
                        class="btn full"
                        type="submit"
                    >
                        حفظ التعديلات
                    </button>

                </form>


                <form
                    method="POST"
                    action="{{ route('admin.product-badges.toggle', $badge) }}"
                    style="margin-top:8px"
                >
                    @csrf
                    @method('PATCH')

                    <button
                        class="btn {{ $badge->is_active ? 'gray' : 'dark' }}"
                        type="submit"
                        style="width:100%"
                    >
                        {{ $badge->is_active
                            ? 'إيقاف الوسم'
                            : 'تفعيل الوسم'
                        }}
                    </button>

                </form>

            </div>

        @empty

            <div>
                لا توجد وسوم حتى الآن.
            </div>

        @endforelse

        </div>

    </section>


    <section class="card">

        <h3>🏷 وضع وسم على منتج</h3>

        <br>

        <form
            method="POST"
            action="{{ route('admin.product-badges.assign') }}"
        >
            @csrf

            <div class="assign-grid">

                <div>
                    <label>الوسم</label>

                    <select
                        name="product_badge_id"
                        required
                    >
                        <option value="">
                            اختر الوسم
                        </option>

                        @foreach($badges->where('is_active', true) as $badge)
                            <option value="{{ $badge->id }}">
                                {{ $badge->icon }}
                                {{ $badge->name_ar }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div>
                    <label>المنتج</label>

                    <select
                        name="product_id"
                        id="badgeProduct"
                        required
                    >
                        <option value="">
                            اختر المنتج
                        </option>

                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->name_ar }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div>
                    <label>الخيار</label>

                    <select
                        name="product_variant_id"
                        id="badgeVariant"
                    >
                        <option value="">
                            كل خيارات المنتج
                        </option>

                        @foreach($products as $product)
                            @foreach($product->variants as $variant)
                                <option
                                    value="{{ $variant->id }}"
                                    data-product="{{ $product->id }}"
                                    style="display:none"
                                >
                                    {{ $variant->color_name_ar ?: '—' }}
                                    {{ $variant->size ? ' / '.$variant->size : '' }}
                                    {{ $variant->sku ? ' ['.$variant->sku.']' : '' }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                </div>


                <div>
                    <label>يبدأ</label>
                    <div class="field-hint">اختياري — بتوقيت عُمان</div>

                    <input
                        type="datetime-local"
                        name="starts_at"
                    >
                </div>


                <div>
                    <label>ينتهي</label>
                    <div class="field-hint">اختياري — بتوقيت عُمان</div>

                    <input
                        type="datetime-local"
                        name="ends_at"
                    >
                </div>


                <button class="btn" type="submit">
                    تطبيق
                </button>

            </div>

        </form>

    </section>


    <section class="card">

        <h3>📋 الوسوم الموضوعة حاليًا</h3>

        <br>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>الوسم</th>
                        <th>المنتج</th>
                        <th>اللون / المقاس</th>
                        <th>يبدأ</th>
                        <th>ينتهي</th>
                        <th>إزالة</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($assignments as $assignment)

                    <tr>

                        <td>
                            {{ $assignment->badge->icon ?? '' }}
                            {{ $assignment->badge->name_ar ?? '—' }}
                        </td>

                        <td>
                            {{ $assignment->product->name_ar ?? '—' }}
                        </td>

                        <td>
                            @if($assignment->variant)
                                {{ $assignment->variant->color_name_ar ?: '—' }}
                                /
                                {{ $assignment->variant->size ?: '—' }}
                            @else
                                كل الخيارات
                            @endif
                        </td>

                        <td>
                            {{ optional($assignment->starts_at)->format('Y-m-d H:i') ?? 'الآن' }}
                        </td>

                        <td>
                            {{ optional($assignment->ends_at)->format('Y-m-d H:i') ?? 'بدون نهاية' }}
                        </td>

                        <td>
                            <form
                                method="POST"
                                action="{{ route(
                                    'admin.product-badges.assignment.destroy',
                                    $assignment
                                ) }}"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn dark"
                                    type="submit"
                                    onclick="return confirm('إزالة هذا الوسم؟')"
                                >
                                    إزالة
                                </button>
                            </form>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            لم يتم وضع أي وسوم بعد.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>


<script>
(() => {

    const livePreview =
        document.getElementById('liveBadgePreview');

    const liveName =
        document.getElementById('liveBadgeName');

    const liveIcon =
        document.getElementById('liveBadgeIcon');

    const nameInput =
        document.getElementById('badgeNameAr');

    const iconInput =
        document.getElementById('badgeIcon');

    const backgroundInput =
        document.getElementById('badgeBackgroundColor');

    const textInput =
        document.getElementById('badgeTextColor');

    const shapeInput =
        document.getElementById('badgeShape');

    const shapeClasses = [
        'pill',
        'rounded',
        'square',
        'corner',
        'ribbon',
        'slanted',
        'hexagon',
        'burst',
        'ticket',
        'outline',
    ];

    function updateLivePreview(){
        if(!livePreview){
            return;
        }

        liveName.textContent =
            nameInput?.value.trim() || 'معاينة الوسم';

        liveIcon.textContent =
            iconInput?.value.trim() || '🏷';

        livePreview.style.backgroundColor =
            backgroundInput?.value || '#e21b23';

        livePreview.style.color =
            textInput?.value || '#ffffff';

        livePreview.classList.remove(...shapeClasses);
        livePreview.classList.add(shapeInput?.value || 'pill');
    }

    [
        nameInput,
        iconInput,
        backgroundInput,
        textInput,
        shapeInput,
    ].forEach(input => {
        input?.addEventListener('input', updateLivePreview);
        input?.addEventListener('change', updateLivePreview);
    });

    updateLivePreview();

    const product =
        document.getElementById('badgeProduct');

    const variant =
        document.getElementById('badgeVariant');

    function updateVariants(){

        const id = product.value;

        [...variant.options].forEach(
            (option,index) => {

                if(index === 0){
                    option.style.display='';
                    return;
                }

                option.style.display =
                    option.dataset.product === id
                        ? ''
                        : 'none';
            }
        );

        variant.value='';
    }

    product?.addEventListener(
        'change',
        updateVariants
    );

})();
</script>

</body>
</html>
