@extends('layouts.store')
@php
$brand = config('storefront.brand.name_ar', 'لمسة أنوثة');
$whatsapp = config('storefront.brand.whatsapp', '96895426555');
@endphp
@section('title', 'كيف تختارين الحقيبة المناسبة؟ دليل للاستخدام اليومي والمناسبات | ' . $brand)
@section('meta_description', 'طريقة سهلة لاختيار الحقيبة حسب الحجم والاستخدام واللون والمناسبة، مع نصائح عملية قبل الشراء من لمسة أنوثة في عُمان.')
@push('styles')
<style>.page{padding:44px 0 80px}.box{max-width:820px;margin:auto;background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:20px;padding:30px}.box h1{margin:0 0 12px}.intro{font-size:16px;color:var(--sf-muted);line-height:2;margin-bottom:24px}.guide-section{padding:18px 0;border-top:1px solid var(--sf-border)}.guide-section h2{font-size:18px;margin:0 0 8px}.guide-section p,.guide-section li{line-height:2;color:var(--sf-text)}.guide-section ul{margin:8px 0 0;padding-inline-start:22px}.links{display:flex;gap:8px;flex-wrap:wrap;margin-top:22px}.legal{margin-top:26px;padding-top:18px;border-top:1px solid var(--sf-border);font-size:12px;color:var(--sf-muted)}.guide-figs{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin:18px 0}.guide-figs figure{margin:0}.guide-figs a{display:block;text-decoration:none}.guide-figs img{display:block;width:100%;height:auto;aspect-ratio:1/1;object-fit:contain;background:#fff;border-radius:14px}.guide-figs figcaption{font-size:13px;color:var(--sf-muted);margin-top:8px;text-align:center;line-height:1.7}@media(max-width:640px){.box{padding:20px}}</style>
@endpush
@push('scripts')
<script>(function(){var f=function(){document.querySelectorAll('img[data-alt-en]').forEach(function(i){i.alt=document.documentElement.lang==='en'?i.dataset.altEn:i.dataset.altAr;});};new MutationObserver(f).observe(document.documentElement,{attributes:true,attributeFilter:['lang']});f();})();</script>
@endpush
@section('content')
<section class="page"><div class="sf-container"><article class="box">
<h1 data-i18n-ar="كيف تختارين الحقيبة المناسبة؟" data-i18n-en="How to choose the right bag">كيف تختارين الحقيبة المناسبة؟</h1>
<p class="intro" data-i18n-ar="الحقيبة ترافقك كل يوم، فاختاريها بهدوء. يختصر لك هذا الدليل الطريق في خمس خطوات بسيطة، مع فقرة أخيرة لحقائب المناسبات." data-i18n-en="Your bag goes with you every day, so choose it calmly. This guide gets you there in five simple steps, with a final section on occasion bags.">الحقيبة ترافقك كل يوم، فاختاريها بهدوء. يختصر لك هذا الدليل الطريق في خمس خطوات بسيطة، مع فقرة أخيرة لحقائب المناسبات.</p>

<section class="guide-section"><h2 data-i18n-ar="1. ابدئي من الاستخدام" data-i18n-en="1. Start with how you will use it">1. ابدئي من الاستخدام</h2>
<p data-i18n-ar="اسألي نفسك: أين سأحملها أكثر؟" data-i18n-en="Ask yourself: where will I carry it most?">اسألي نفسك: أين سأحملها أكثر؟</p>
<ul>
<li><strong data-i18n-ar="للعمل أو الجامعة:" data-i18n-en="For work or university:">للعمل أو الجامعة:</strong> <span data-i18n-ar="تحتاجين مساحة تتسع للأوراق أو الجهاز، وحزامًا مريحًا للكتف." data-i18n-en="You need room for papers or a laptop, and a strap that is comfortable on the shoulder.">تحتاجين مساحة تتسع للأوراق أو الجهاز، وحزامًا مريحًا للكتف.</span></li>
<li><strong data-i18n-ar="للخروج اليومي:" data-i18n-en="For everyday outings:">للخروج اليومي:</strong> <span data-i18n-ar="حقيبة متوسطة تكفي لمستلزماتك دون أن تثقل عليك." data-i18n-en="A medium bag that fits your essentials without weighing you down.">حقيبة متوسطة تكفي لمستلزماتك دون أن تثقل عليك.</span></li>
<li><strong data-i18n-ar="للمناسبات:" data-i18n-en="For occasions:">للمناسبات:</strong> <span data-i18n-ar="حقيبة صغيرة بتصميم أنيق، وسنتحدث عنها في آخر الدليل." data-i18n-en="A small bag with an elegant design, which we cover at the end of the guide.">حقيبة صغيرة بتصميم أنيق، وسنتحدث عنها في آخر الدليل.</span></li>
</ul>
<p data-i18n-ar="اختاري حقيبة واحدة لاستخدامها الأساسي، ثم أضيفي غيرها لاحقًا إن أحببتِ." data-i18n-en="Pick one bag for everyday use first, then add others later if you like.">اختاري حقيبة واحدة لاستخدامها الأساسي، ثم أضيفي غيرها لاحقًا إن أحببتِ.</p></section>

<section class="guide-section"><h2 data-i18n-ar="2. قيسي الحجم بما تحملينه فعلًا" data-i18n-en="2. Size it by what you actually carry">2. قيسي الحجم بما تحملينه فعلًا</h2>
<p data-i18n-ar="قبل الطلب، ضعي أغراضك المعتادة أمامك: الهاتف والمحفظة والمفاتيح وأدوات التجميل الصغيرة. ثم قارنيها بأبعاد الحقيبة المكتوبة في صفحة المنتج. إن كانت أغراضك تملأ نصف الحقيبة فقط، فمقاسها مناسب. وإن كنتِ تضطرين إلى ترتيبها بالقوة، فاختاري مقاسًا أكبر." data-i18n-en="Before ordering, lay out your usual items: your phone, wallet, keys and small makeup essentials. Then compare them with the bag's dimensions on the product page. If your items fill only half the bag, the size works. If you have to force everything in, choose a larger size.">قبل الطلب، ضعي أغراضك المعتادة أمامك: الهاتف والمحفظة والمفاتيح وأدوات التجميل الصغيرة. ثم قارنيها بأبعاد الحقيبة المكتوبة في صفحة المنتج. إن كانت أغراضك تملأ نصف الحقيبة فقط، فمقاسها مناسب. وإن كنتِ تضطرين إلى ترتيبها بالقوة، فاختاري مقاسًا أكبر.</p></section>

<section class="guide-section"><h2 data-i18n-ar="3. اختاري لونًا يناسب ملابسك" data-i18n-en="3. Choose a color that suits your wardrobe">3. اختاري لونًا يناسب ملابسك</h2>
<ul>
<li><strong data-i18n-ar="اللون المحايد" data-i18n-en="Neutral colors">اللون المحايد</strong> <span data-i18n-ar="(الأسود أو البيج أو البني) ينسجم مع أغلب ما في خزانتك، وهو الأنسب للحقيبة الأولى." data-i18n-en="(black, beige or brown) go with most of what is in your wardrobe, and suit a first bag best.">(الأسود أو البيج أو البني) ينسجم مع أغلب ما في خزانتك، وهو الأنسب للحقيبة الأولى.</span></li>
<li><strong data-i18n-ar="اللون الجريء" data-i18n-en="Bold colors">اللون الجريء</strong> <span data-i18n-ar="يمنح إطلالتك لمسة مختلفة، ويصلح قطعةً ثانية تغيّرين بها المزاج." data-i18n-en="give your look a different touch, and make a good second piece to change your mood.">يمنح إطلالتك لمسة مختلفة، ويصلح قطعةً ثانية تغيّرين بها المزاج.</span></li>
</ul>
<div class="guide-figs">
<figure><a href="{{ url('/products/74') }}"><img src="{{ asset('images/guide/guide-bag-neutral.jpg') }}" width="800" height="1031" loading="lazy" decoding="async" alt="حقيبة يد بنية بمقبض علوي، مثال على لون محايد" data-alt-ar="حقيبة يد بنية بمقبض علوي، مثال على لون محايد" data-alt-en="Brown top-handle handbag, an example of a neutral color"></a><figcaption data-i18n-ar="لون محايد · حقيبة 1025137A" data-i18n-en="Neutral color · Bag 1025137A">لون محايد · حقيبة 1025137A</figcaption></figure>
<figure><a href="{{ url('/products/48') }}"><img src="{{ asset('images/guide/guide-bag-bold.jpg') }}" width="800" height="800" loading="lazy" decoding="async" alt="حقيبة يد زرقاء فاتحة بمقبضين، مثال على لمسة لون" data-alt-ar="حقيبة يد زرقاء فاتحة بمقبضين، مثال على لمسة لون" data-alt-en="Light blue handbag with two handles, an example of a pop of color"></a><figcaption data-i18n-ar="لمسة لون · حقيبة AA012603086" data-i18n-en="A pop of color · Bag AA012603086">لمسة لون · حقيبة AA012603086</figcaption></figure>
</div>
<p data-i18n-ar="انظري إلى ألوان عباءاتك وفساتينك وأحذيتك الأكثر استخدامًا، وابدئي منها." data-i18n-en="Look at the colors of the abayas, dresses and shoes you wear most, and start from there.">انظري إلى ألوان عباءاتك وفساتينك وأحذيتك الأكثر استخدامًا، وابدئي منها.</p></section>

<section class="guide-section"><h2 data-i18n-ar="4. انتبهي لطريقة الحمل" data-i18n-en="4. Think about how you will carry it">4. انتبهي لطريقة الحمل</h2>
<p data-i18n-ar="الحزام القصير يناسب الحمل باليد أو على الكتف القريب من الجسم، والحزام الطويل أريح عند المشي الطويل والتسوق. وإذا كانت الحقيبة بحزام قابل للتعديل أو الإزالة، فهي تمنحك أكثر من طريقة للحمل." data-i18n-en="A short strap suits carrying by hand or close to the body on the shoulder, while a long strap is more comfortable for long walks and shopping. A bag with an adjustable or removable strap gives you more than one way to carry it.">الحزام القصير يناسب الحمل باليد أو على الكتف القريب من الجسم، والحزام الطويل أريح عند المشي الطويل والتسوق. وإذا كانت الحقيبة بحزام قابل للتعديل أو الإزالة، فهي تمنحك أكثر من طريقة للحمل.</p></section>

<section class="guide-section"><h2 data-i18n-ar="5. افحصي التفاصيل قبل الشراء" data-i18n-en="5. Check the details before you buy">5. افحصي التفاصيل قبل الشراء</h2>
<p data-i18n-ar="راجعي صور المنتج جيدًا:" data-i18n-en="Look closely at the product photos:">راجعي صور المنتج جيدًا:</p>
<ul>
<li data-i18n-ar="هل الإغلاق أو السحاب واضح؟" data-i18n-en="Is the closure or zipper clearly visible?">هل الإغلاق أو السحاب واضح؟</li>
<li data-i18n-ar="هل في الحقيبة جيب داخلي لأغراضك الصغيرة؟" data-i18n-en="Is there an inner pocket for your small items?">هل في الحقيبة جيب داخلي لأغراضك الصغيرة؟</li>
<li data-i18n-ar="هل الخياطة والحواف مرتبة في الصور؟" data-i18n-en="Are the stitching and edges neat in the photos?">هل الخياطة والحواف مرتبة في الصور؟</li>
</ul>
<p data-i18n-ar="وإن أردتِ تفصيلًا غير ظاهر في الصور، فاسأليننا على واتساب في ساعات العمل." data-i18n-en="If you want a detail that is not visible in the photos, ask us on WhatsApp during working hours.">وإن أردتِ تفصيلًا غير ظاهر في الصور، فاسأليننا على واتساب في ساعات العمل.</p></section>

<section class="guide-section"><h2 data-i18n-ar="حقيبة المناسبات" data-i18n-en="Occasion bags">حقيبة المناسبات</h2>
<p data-i18n-ar="للأعراس والسهرات، اختاري حقيبة أصغر بتصميم أنيق، ولونًا يتناسق مع حذائك. تكفي لأغراضك الأساسية فقط: الهاتف ومحفظة صغيرة وأحمر الشفاه. وإن أردتِ حملها باليد، فالحزام القصير أو السلسلة الرفيعة مناسبان." data-i18n-en="For weddings and evening events, choose a smaller bag with an elegant design, in a color that goes with your shoes. It only needs to hold the essentials: your phone, a small wallet and lipstick. If you would like to carry it by hand, a short strap or a slim chain works well.">للأعراس والسهرات، اختاري حقيبة أصغر بتصميم أنيق، ولونًا يتناسق مع حذائك. تكفي لأغراضك الأساسية فقط: الهاتف ومحفظة صغيرة وأحمر الشفاه. وإن أردتِ حملها باليد، فالحزام القصير أو السلسلة الرفيعة مناسبان.</p></section>

<section class="guide-section"><h2 data-i18n-ar="قبل أن تطلبي" data-i18n-en="Before you order">قبل أن تطلبي</h2>
<ul>
<li data-i18n-ar="اختاري اللون والمقاس من صفحة المنتج لترَي المتوفر منهما. وإن كان اللون أو المقاس غير متوفر، فقد يظهر لك خيار الحجز." data-i18n-en="Choose the color and size on the product page to see what is available. If a color or size is out of stock, you may see a reserve option.">اختاري اللون والمقاس من صفحة المنتج لترَي المتوفر منهما. وإن كان اللون أو المقاس غير متوفر، فقد يظهر لك خيار الحجز.</li>
<li data-i18n-ar="تظهر لك وسائل الدفع المتاحة وخيارات التوصيل أو الاستلام من المتجر عند إتمام الطلب." data-i18n-en="The available payment methods and the delivery or store pickup options appear when you complete your order.">تظهر لك وسائل الدفع المتاحة وخيارات التوصيل أو الاستلام من المتجر عند إتمام الطلب.</li>
<li><span data-i18n-ar="يحق لك طلب الإرجاع أو الاستبدال خلال 7 أيام من الاستلام، بشرط أن يكون المنتج بحالته الأصلية وغير مستخدم مع تغليفه وملحقاته، وفق" data-i18n-en="You can request a return or exchange within 7 days of receipt, provided the product is in its original condition, unused, and comes with its packaging and accessories, according to the published">يحق لك طلب الإرجاع أو الاستبدال خلال 7 أيام من الاستلام، بشرط أن يكون المنتج بحالته الأصلية وغير مستخدم مع تغليفه وملحقاته، وفق</span> <a href="{{ url('/returns') }}" data-i18n-ar="سياسة الاسترجاع" data-i18n-en="returns policy">سياسة الاسترجاع</a><span data-i18n-ar=" المنشورة." data-i18n-en="."> المنشورة.</span></li>
</ul>
<div class="links"><a class="sf-button sf-button--primary" href="{{ url('/products?category=3') }}" data-i18n-ar="تصفحي الحقائب" data-i18n-en="Browse bags">تصفحي الحقائب</a><a class="sf-button sf-button--secondary" target="_blank" rel="noopener" href="https://api.whatsapp.com/send?phone={{ $whatsapp }}" data-i18n-ar="اسألينا على واتساب" data-i18n-en="Ask us on WhatsApp">اسألينا على واتساب</a><a class="sf-button sf-button--secondary" href="{{ url('/guide/shoes') }}" data-i18n-ar="دليل اختيار الحذاء" data-i18n-en="Shoe buying guide">دليل اختيار الحذاء</a></div></section>

<div class="legal">
@if(config('storefront.legal.commercial_registration'))<div>السجل التجاري: {{ config('storefront.legal.commercial_registration') }}</div>@endif
@if(config('storefront.legal.license_number'))<div>رقم الترخيص: {{ config('storefront.legal.license_number') }}</div>@endif
</div>
</article></div></section>
@endsection
