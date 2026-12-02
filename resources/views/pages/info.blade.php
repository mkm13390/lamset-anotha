@extends('layouts.store')
@php
$brand=config('storefront.brand.name_ar','لمسة أنوثة');
$whatsapp=config('storefront.brand.whatsapp','96895426555');
$pages=[
'about'=>[
    'title'=>'من نحن',
    'intro'=>'لمسة أنوثة متجر عُماني للحقائب والأحذية والإكسسوارات والمنتجات النسائية المختارة.',
    'sections'=>[
        ['title'=>'هدفنا','text'=>'تقديم تجربة شراء واضحة وسهلة، مع عرض السعر والمخزون وخيارات المنتج قبل إتمام الطلب.'],
        ['title'=>'خدمة العملاء','text'=>'يمكن التواصل معنا للاستفسار عن المنتجات والطلبات والشحن عبر القنوات الموضحة في الموقع.'],
    ],
],
'contact'=>[
    'title'=>'تواصل معنا',
    'intro'=>'يسعدنا استقبال استفساراتك ومساعدتك في الطلبات والمنتجات.',
    'sections'=>[
        ['title'=>'واتساب','text'=>'للاستفسار السريع عن المنتجات أو حالة الطلب استخدمي زر واتساب في الموقع.'],
        ['title'=>'ساعات الرد','text'=>'نجيب على الرسائل خلال ساعات عمل المتجر، وقد يستغرق الرد وقتًا أطول في أيام الضغط والإجازات.'],
    ],
],
'shipping'=>[
    'title'=>'سياسة الشحن والتوصيل',
    'intro'=>'يتم توصيل الطلبات إلى المناطق التي تظهر لها خدمة شحن متاحة أثناء إتمام الطلب.',
    'sections'=>[
        ['title'=>'رسوم التوصيل','text'=>'تظهر الرسوم النهائية حسب المحافظة والولاية قبل تأكيد الطلب. إذا لم يظهر سعر متاح فلن يُعتمد التوصيل ويمكن اختيار الاستلام من المتجر.'],
        ['title'=>'مدة التوصيل','text'=>'المدة المعروضة تقديرية وتبدأ بعد تأكيد الطلب والدفع عند الحاجة، وقد تتأثر بعنوان العميل أو شركة الشحن أو الظروف الخارجة عن السيطرة.'],
        ['title'=>'دقة العنوان','text'=>'يتحمل العميل مسؤولية إدخال رقم هاتف وعنوان صحيحين. قد يتأخر الطلب عند تعذر التواصل أو نقص بيانات العنوان.'],
        ['title'=>'فحص الشحنة','text'=>'عند وجود تلف ظاهر أو اختلاف، يرجى تصوير الشحنة والتواصل معنا فور الاستلام مع ذكر رقم الطلب.'],
    ],
],
'returns'=>[
    'title'=>'سياسة الاسترجاع والاستبدال',
    'intro'=>'تُعالج طلبات الإرجاع والاستبدال وفق السياسة النشطة الظاهرة في حساب العميل وحالة المنتج.',
    'sections'=>[
        ['title'=>'تقديم الطلب','text'=>'يمكن للعميلة المسجلة تقديم طلب من صفحة حسابها مع تحديد المنتج والسبب وإرفاق المعلومات المطلوبة.'],
        ['title'=>'حالة المنتج','text'=>'يجب أن يكون المنتج بحالته الأصلية وغير مستخدم مع ملحقاته وتغليفه، ما لم يكن سبب الطلب عيبًا أو اختلافًا مثبتًا.'],
        ['title'=>'المراجعة والاسترداد','text'=>'يتم فحص الطلب والمنتج قبل الاعتماد. تُحدد طريقة الاسترداد بحسب وسيلة الدفع والسياسة المعتمدة، وقد تُخصم تكاليف الشحن عندما تكون على العميل.'],
        ['title'=>'المنتجات المستثناة','text'=>'قد تُستثنى المنتجات التي لا يمكن إعادتها لأسباب صحية أو المنتجات المخصصة أو المستخدمة، ويظهر ذلك في وصف المنتج أو السياسة الفعالة.'],
    ],
],
'privacy'=>[
    'title'=>'سياسة الخصوصية',
    'intro'=>'نستخدم بياناتك بالقدر اللازم لتشغيل المتجر وتنفيذ الطلبات وخدمة العملاء وحماية الحسابات.',
    'sections'=>[
        ['title'=>'البيانات التي نجمعها','text'=>'قد تشمل الاسم ورقم الهاتف والبريد والعنوان وبيانات الطلب والدفع وحالة الشحنة وسجلات الدخول التقنية. لا يخزن المتجر كلمات مرور حسابات Google أو Facebook.'],
        ['title'=>'سبب الاستخدام','text'=>'نستخدم البيانات لإنشاء الحساب وتنفيذ الطلب والتوصيل وإرسال الإشعارات ومنع الاحتيال وتحسين الخدمة والالتزام بالمتطلبات النظامية.'],
        ['title'=>'المشاركة والحفظ','text'=>'قد تُشارك البيانات الضرورية مع مزود الدفع أو شركة الشحن عند استخدام خدماتهما. نحفظ البيانات للمدة اللازمة للتشغيل والمتطلبات المحاسبية والنظامية.'],
        ['title'=>'حقوق العميل','text'=>'يمكن طلب تصحيح بيانات الحساب أو الاستفسار عن استخدامها أو طلب حذف ما يمكن حذفه نظاميًا عبر التواصل معنا.'],
        ['title'=>'الأمان','text'=>'نطبق ضوابط وصول وسجلات أمنية واتصالات مشفرة، ومع ذلك لا توجد خدمة إلكترونية خالية تمامًا من المخاطر.'],
    ],
],
'terms'=>[
    'title'=>'الشروط والأحكام',
    'intro'=>'باستخدام المتجر أو إنشاء طلب، يوافق العميل على هذه الشروط والسياسات المرتبطة بها.',
    'sections'=>[
        ['title'=>'المنتجات والأسعار','text'=>'نبذل جهدًا لعرض الصور والوصف والسعر والمخزون بدقة. يمكن تصحيح الخطأ الواضح أو إلغاء الطلب غير القابل للتنفيذ مع إشعار العميل.'],
        ['title'=>'الطلبات','text'=>'إرسال الطلب لا يعني قبوله النهائي حتى تتم مراجعته وتأكيد توفر المنتجات والعنوان وطريقة الدفع والشحن.'],
        ['title'=>'الدفع','text'=>'تظهر وسائل الدفع المفعلة فقط. يتحمل العميل مسؤولية صحة بياناته، ولا يطلب المتجر إرسال المفاتيح أو كلمات المرور عبر المحادثات.'],
        ['title'=>'الشحن والإرجاع','text'=>'تطبق سياسة الشحن وسياسة الاسترجاع المنشورتان في الموقع كجزء من هذه الشروط.'],
        ['title'=>'الاستخدام المقبول','text'=>'يُمنع إساءة استخدام الموقع أو محاولة الوصول غير المصرح أو تقديم بيانات مضللة أو تنفيذ طلبات احتيالية.'],
        ['title'=>'التحديثات','text'=>'قد نحدّث هذه الشروط عند تطوير الخدمة. يظهر تاريخ آخر تحديث في أسفل الصفحة.'],
    ],
],
];
$current=$pages[$page] ?? $pages['about'];
@endphp
@section('title',$current['title'].' | '.$brand)
@push('styles')
<style>.page{padding:44px 0 80px}.box{max-width:920px;margin:auto;background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:20px;padding:30px}.box h1{margin:0 0 12px}.intro{font-size:16px;color:var(--sf-muted);line-height:2;margin-bottom:24px}.policy-section{padding:18px 0;border-top:1px solid var(--sf-border)}.policy-section h2{font-size:18px;margin:0 0 8px}.policy-section p{color:var(--sf-muted);line-height:2;margin:0}.links{display:flex;gap:8px;flex-wrap:wrap;margin-top:20px}.legal{margin-top:26px;padding-top:18px;border-top:1px solid var(--sf-border);font-size:12px;color:var(--sf-muted)}@media(max-width:620px){.box{padding:20px}}</style>
@endpush
@section('content')
<section class="page"><div class="sf-container"><article class="box">
<h1>{{ $current['title'] }}</h1><p class="intro">{{ $current['intro'] }}</p>
@foreach($current['sections'] as $section)<section class="policy-section"><h2>{{ $section['title'] }}</h2><p>{{ $section['text'] }}</p></section>@endforeach
@if($page==='contact')<div class="links"><a class="sf-button sf-button--primary" target="_blank" rel="noopener" href="https://api.whatsapp.com/send?phone={{ $whatsapp }}">WhatsApp</a><a class="sf-button sf-button--secondary" target="_blank" rel="noopener" href="https://www.instagram.com/{{ config('storefront.brand.instagram','mkm13390') }}">Instagram</a></div>@endif
<div class="legal">
@if(config('storefront.legal.business_name'))<div>{{ config('storefront.legal.business_name') }}</div>@endif
@if(config('storefront.legal.commercial_registration'))<div>السجل التجاري: {{ config('storefront.legal.commercial_registration') }}</div>@endif
@if(config('storefront.legal.license_number'))<div>رقم الترخيص: {{ config('storefront.legal.license_number') }}</div>@endif
<div>آخر تحديث: 8 سبتمبر 2026</div><div>للاستفسار: <a href="https://api.whatsapp.com/send?phone={{ $whatsapp }}">WhatsApp</a></div>
</div>
</article></div></section>
@endsection
