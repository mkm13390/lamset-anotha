@extends('layouts.store')
@php
$brand = config('storefront.brand.name_ar', 'لمسة أنوثة');
$whatsapp = config('storefront.brand.whatsapp', '96895426555');
@endphp
@section('title', 'كيف تختارين الحذاء المناسب؟ دليل للراحة والمناسبات | ' . $brand)
@section('meta_description', 'نصائح عملية لاختيار الحذاء حسب المقاس والاستخدام والكعب واللون، قبل الشراء من لمسة أنوثة في عُمان.')
@push('styles')
<style>.page{padding:44px 0 80px}.box{max-width:820px;margin:auto;background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:20px;padding:30px}.box h1{margin:0 0 12px}.intro{font-size:16px;color:var(--sf-muted);line-height:2;margin-bottom:24px}.guide-section{padding:18px 0;border-top:1px solid var(--sf-border)}.guide-section h2{font-size:18px;margin:0 0 8px}.guide-section p,.guide-section li{line-height:2;color:var(--sf-text)}.guide-section ul{margin:8px 0 0;padding-inline-start:22px}.links{display:flex;gap:8px;flex-wrap:wrap;margin-top:22px}.legal{margin-top:26px;padding-top:18px;border-top:1px solid var(--sf-border);font-size:12px;color:var(--sf-muted)}.guide-figs{margin:18px 0}.guide-figs figure{margin:0 auto;max-width:440px}.guide-figs a{display:block;text-decoration:none}.guide-figs img{display:block;width:100%;height:auto;aspect-ratio:4/3;object-fit:contain;background:#fff;border-radius:14px}.guide-figs figcaption{font-size:13px;color:var(--sf-muted);margin-top:8px;text-align:center;line-height:1.7}@media(max-width:640px){.box{padding:20px}}</style>
@endpush
@push('scripts')
<script>(function(){var f=function(){document.querySelectorAll('img[data-alt-en]').forEach(function(i){i.alt=document.documentElement.lang==='en'?i.dataset.altEn:i.dataset.altAr;});};new MutationObserver(f).observe(document.documentElement,{attributes:true,attributeFilter:['lang']});f();})();</script>
@endpush
@section('content')
<section class="page"><div class="sf-container"><article class="box">
<h1 data-i18n-ar="كيف تختارين الحذاء المناسب؟" data-i18n-en="How to choose the right shoes">كيف تختارين الحذاء المناسب؟</h1>
<p class="intro" data-i18n-ar="الحذاء المريح يغيّر يومك كله، والحذاء الأنيق يكمل إطلالتك. يساعدك هذا الدليل على الاختيار في خمس خطوات بسيطة." data-i18n-en="A comfortable pair of shoes changes your whole day, and an elegant pair completes your look. This guide helps you choose in five simple steps.">الحذاء المريح يغيّر يومك كله، والحذاء الأنيق يكمل إطلالتك. يساعدك هذا الدليل على الاختيار في خمس خطوات بسيطة.</p>

<section class="guide-section"><h2 data-i18n-ar="1. ابدئي من الاستخدام" data-i18n-en="1. Start with how you will use them">1. ابدئي من الاستخدام</h2>
<p data-i18n-ar="اسألي نفسك: أين سأرتديه أكثر؟" data-i18n-en="Ask yourself: where will I wear them most?">اسألي نفسك: أين سأرتديه أكثر؟</p>
<ul>
<li><strong data-i18n-ar="للعمل أو الجامعة:" data-i18n-en="For work or university:">للعمل أو الجامعة:</strong> <span data-i18n-ar="حذاء مريح للمشي والوقوف لساعات طويلة." data-i18n-en="Comfortable shoes for walking and standing for long hours.">حذاء مريح للمشي والوقوف لساعات طويلة.</span></li>
<li><strong data-i18n-ar="للخروج اليومي:" data-i18n-en="For everyday outings:">للخروج اليومي:</strong> <span data-i18n-ar="حذاء خفيف يناسب أغلب الملابس." data-i18n-en="Light shoes that go with most outfits.">حذاء خفيف يناسب أغلب الملابس.</span></li>
<li><strong data-i18n-ar="للمناسبات:" data-i18n-en="For occasions:">للمناسبات:</strong> <span data-i18n-ar="حذاء أنيق بكعب يناسب المدة التي ستبقين فيها." data-i18n-en="Elegant shoes with a heel that suits how long you will be there.">حذاء أنيق بكعب يناسب المدة التي ستبقين فيها.</span></li>
</ul>
<div class="guide-figs">
<figure><a href="{{ url('/products/29') }}"><img src="{{ asset('images/guide/guide-shoes-flat.jpg') }}" width="800" height="600" loading="lazy" decoding="async" alt="حذاء مسطح عنابي من الدانتيل بحزام وإبزيم، مثال على حذاء مريح للاستخدام اليومي" data-alt-ar="حذاء مسطح عنابي من الدانتيل بحزام وإبزيم، مثال على حذاء مريح للاستخدام اليومي" data-alt-en="Burgundy lace flat shoes with a buckled strap, an example of comfortable everyday shoes"></a><figcaption data-i18n-ar="حذاء مسطح للاستخدام اليومي · حذاء DRS-14" data-i18n-en="Flat shoes for everyday use · Shoes DRS-14">حذاء مسطح للاستخدام اليومي · حذاء DRS-14</figcaption></figure>
</div>
<p data-i18n-ar="اختاري زوجًا واحدًا لاستخدامه الأساسي، ثم أضيفي غيره لاحقًا إن أحببتِ." data-i18n-en="Pick one pair for everyday use first, then add others later if you like.">اختاري زوجًا واحدًا لاستخدامه الأساسي، ثم أضيفي غيره لاحقًا إن أحببتِ.</p></section>

<section class="guide-section"><h2 data-i18n-ar="2. ابدئي بالمقاس الصحيح" data-i18n-en="2. Get the size right first">2. ابدئي بالمقاس الصحيح</h2>
<p data-i18n-ar="قيسي قدمك في آخر النهار، فالقدم تنتفخ قليلًا خلال اليوم. ثم قارني القياس بجدول المقاسات في صفحة المنتج إن وُجد. وإذا كنتِ بين مقاسين، فالأكبر أريح غالبًا. وتذكري أن المقاس قد يختلف قليلًا بين موديل وآخر، فاقرئي وصف المنتج." data-i18n-en="Measure your foot late in the day, since feet swell slightly as the day goes on. Then compare the measurement with the size chart on the product page, if there is one. If you are between two sizes, the larger one is usually more comfortable. Keep in mind that sizing can vary slightly between models, so read the product description.">قيسي قدمك في آخر النهار، فالقدم تنتفخ قليلًا خلال اليوم. ثم قارني القياس بجدول المقاسات في صفحة المنتج إن وُجد. وإذا كنتِ بين مقاسين، فالأكبر أريح غالبًا. وتذكري أن المقاس قد يختلف قليلًا بين موديل وآخر، فاقرئي وصف المنتج.</p></section>

<section class="guide-section"><h2 data-i18n-ar="3. اختاري الكعب المناسب" data-i18n-en="3. Choose the right heel">3. اختاري الكعب المناسب</h2>
<p data-i18n-ar="الكعب المنخفض أو المتوسط أنسب للمشي الطويل، والكعب العالي يناسب المناسبات القصيرة. والقاعدة العريضة أثبت من الرفيعة، خصوصًا على الأرض غير المستوية." data-i18n-en="A low or medium heel suits long walks, while a high heel suits shorter occasions. A wide base is steadier than a thin one, especially on uneven ground.">الكعب المنخفض أو المتوسط أنسب للمشي الطويل، والكعب العالي يناسب المناسبات القصيرة. والقاعدة العريضة أثبت من الرفيعة، خصوصًا على الأرض غير المستوية.</p></section>

<section class="guide-section"><h2 data-i18n-ar="4. اختاري اللون" data-i18n-en="4. Choose the color">4. اختاري اللون</h2>
<ul>
<li><strong data-i18n-ar="اللون المحايد" data-i18n-en="Neutral colors">اللون المحايد</strong> <span data-i18n-ar="(الأسود أو البيج أو البني) ينسجم مع أغلب ما في خزانتك، وهو الأنسب للزوج الأول." data-i18n-en="(black, beige or brown) go with most of what is in your wardrobe, and suit a first pair best.">(الأسود أو البيج أو البني) ينسجم مع أغلب ما في خزانتك، وهو الأنسب للزوج الأول.</span></li>
<li><strong data-i18n-ar="التناسق مع الحقيبة" data-i18n-en="Matching your bag">التناسق مع الحقيبة</strong> <span data-i18n-ar="لإطلالة متناسقة، اختاري حذاءً قريبًا من لون حقيبتك." data-i18n-en="for a coordinated look, choose shoes close to the color of your bag.">لإطلالة متناسقة، اختاري حذاءً قريبًا من لون حقيبتك.</span></li>
</ul></section>

<section class="guide-section"><h2 data-i18n-ar="5. افحصي التفاصيل قبل الشراء" data-i18n-en="5. Check the details before you buy">5. افحصي التفاصيل قبل الشراء</h2>
<p data-i18n-ar="راجعي صور المنتج جيدًا:" data-i18n-en="Look closely at the product photos:">راجعي صور المنتج جيدًا:</p>
<ul>
<li data-i18n-ar="هل النعل يبدو ثابتًا ومناسبًا للمشي؟" data-i18n-en="Does the sole look stable and suitable for walking?">هل النعل يبدو ثابتًا ومناسبًا للمشي؟</li>
<li data-i18n-ar="هل الجزء الداخلي يبدو مريحًا ومبطّنًا؟" data-i18n-en="Does the inside look comfortable and padded?">هل الجزء الداخلي يبدو مريحًا ومبطّنًا؟</li>
<li data-i18n-ar="هل الحزام أو الإغلاق واضح؟" data-i18n-en="Is the strap or closure clearly visible?">هل الحزام أو الإغلاق واضح؟</li>
</ul>
<p data-i18n-ar="وإن أردتِ تفصيلًا غير ظاهر في الصور، فاسأليننا على واتساب في ساعات العمل." data-i18n-en="If you want a detail that is not visible in the photos, ask us on WhatsApp during working hours.">وإن أردتِ تفصيلًا غير ظاهر في الصور، فاسأليننا على واتساب في ساعات العمل.</p></section>

<section class="guide-section"><h2 data-i18n-ar="قبل أن تطلبي" data-i18n-en="Before you order">قبل أن تطلبي</h2>
<ul>
<li data-i18n-ar="اختاري اللون والمقاس من صفحة المنتج لترَي المتوفر منهما. وإن كان اللون أو المقاس غير متوفر، فقد يظهر لك خيار الحجز." data-i18n-en="Choose the color and size on the product page to see what is available. If a color or size is out of stock, you may see a reserve option.">اختاري اللون والمقاس من صفحة المنتج لترَي المتوفر منهما. وإن كان اللون أو المقاس غير متوفر، فقد يظهر لك خيار الحجز.</li>
<li data-i18n-ar="تظهر لك وسائل الدفع المتاحة وخيارات التوصيل أو الاستلام من المتجر عند إتمام الطلب." data-i18n-en="The available payment methods and the delivery or store pickup options appear when you complete your order.">تظهر لك وسائل الدفع المتاحة وخيارات التوصيل أو الاستلام من المتجر عند إتمام الطلب.</li>
<li data-i18n-ar="جرّبي الحذاء داخل المنزل على سطح نظيف، وتجنبي الخروج به حتى تتأكدي أنه مناسب، فشرط الإرجاع أن يكون المنتج غير مستخدم." data-i18n-en="Try the shoes on indoors, on a clean surface, and avoid wearing them outside until you are sure they fit, because the return policy requires the product to be unused.">جرّبي الحذاء داخل المنزل على سطح نظيف، وتجنبي الخروج به حتى تتأكدي أنه مناسب، فشرط الإرجاع أن يكون المنتج غير مستخدم.</li>
<li><span data-i18n-ar="يحق لك طلب الإرجاع أو الاستبدال خلال 7 أيام من الاستلام، بشرط أن يكون المنتج بحالته الأصلية وغير مستخدم مع تغليفه وملحقاته، وفق" data-i18n-en="You can request a return or exchange within 7 days of receipt, provided the product is in its original condition, unused, and comes with its packaging and accessories, according to the published">يحق لك طلب الإرجاع أو الاستبدال خلال 7 أيام من الاستلام، بشرط أن يكون المنتج بحالته الأصلية وغير مستخدم مع تغليفه وملحقاته، وفق</span> <a href="{{ url('/returns') }}" data-i18n-ar="سياسة الاسترجاع" data-i18n-en="returns policy">سياسة الاسترجاع</a><span data-i18n-ar=" المنشورة." data-i18n-en="."> المنشورة.</span></li>
</ul>
<div class="links"><a class="sf-button sf-button--primary" href="{{ url('/products?category=1') }}" data-i18n-ar="تصفحي الأحذية" data-i18n-en="Browse shoes">تصفحي الأحذية</a><a class="sf-button sf-button--secondary" target="_blank" rel="noopener" href="https://api.whatsapp.com/send?phone={{ $whatsapp }}" data-i18n-ar="اسألينا على واتساب" data-i18n-en="Ask us on WhatsApp">اسألينا على واتساب</a><a class="sf-button sf-button--secondary" href="{{ url('/guide/bag') }}" data-i18n-ar="دليل اختيار الحقيبة" data-i18n-en="Bag buying guide">دليل اختيار الحقيبة</a></div></section>

<div class="legal">
@if(config('storefront.legal.commercial_registration'))<div>السجل التجاري: {{ config('storefront.legal.commercial_registration') }}</div>@endif
@if(config('storefront.legal.license_number'))<div>رقم الترخيص: {{ config('storefront.legal.license_number') }}</div>@endif
</div>
</article></div></section>
@endsection
