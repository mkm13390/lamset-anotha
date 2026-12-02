@if(app(\App\Services\ShoppingAssistant::class)->enabled())
<link rel="stylesheet" href="{{ asset('css/shopping-assistant.css') }}?v=3">
<button type="button" class="shopping-assistant-launch" id="assistant-launch" aria-controls="shopping-assistant" aria-expanded="false">✦ مساعد التسوّق</button>
<section id="shopping-assistant" class="shopping-assistant" role="dialog" aria-modal="true" aria-labelledby="assistant-title" hidden data-endpoint="{{ route('shopping-assistant.ask') }}">
<header><div><strong id="assistant-title">لمسة ذكية</strong><small>اختيارات من منتجات المتجر</small></div><button type="button" id="assistant-close" aria-label="إغلاق مساعد التسوق">×</button></header>
<div class="assistant-messages" id="assistant-messages" role="log" aria-live="polite" aria-relevant="additions"><p class="assistant-message">أخبريني بما تبحثين عنه وميزانيتك بالريال العُماني. أساعدك في الاختيار والمقارنة ومعرفة سياسات الشحن والإرجاع.</p></div>
<div class="assistant-shortcuts"><button type="button" data-assistant-prompt="أبحث عن هدية بميزانية 15 ريال عماني">هدية بميزانيتي</button><button type="button" data-assistant-prompt="ما سياسة الشحن؟">الشحن</button><button type="button" data-assistant-prompt="ما سياسة الإرجاع والاستبدال؟">الإرجاع</button></div>
<div class="assistant-compare"><button type="button" id="assistant-compare" disabled>مقارنة المختار (0/3)</button><button type="button" id="assistant-reset">محادثة جديدة</button></div>
<p id="assistant-status" role="status"></p>
<form id="assistant-form"><label class="assistant-sr-only" for="assistant-input">رسالتك للمساعد</label><input id="assistant-input" maxlength="600" required autocomplete="off" placeholder="مثلًا: حقيبة سوداء حتى 20 ريالًا"><button type="submit" id="assistant-send">إرسال</button></form>
<small class="assistant-note">الأسعار والتوفّر من المتجر وتُراجع عند الشراء. تُرسل رسالتك وسياق المحادثة إلى OpenAI؛ لا تكتبي بيانات دفع أو بيانات شخصية.</small>
</section>
<script src="{{ asset('js/shopping-assistant.js') }}?v=3" defer></script>
@endif
