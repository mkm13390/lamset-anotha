/* لمسة أنوثة — ترجمة إنجليزية للنصوص التي لا تحمل مفاتيح data-i18n.
   تعمل فقط عندما تكون لغة الصفحة en، وتحفظ الأصل العربي لاسترجاعه عند التبديل. */
(function () {
  'use strict';
  var root = document.documentElement;
  var DICT = {"ألوان الثيمات":"Theme colors","إغلاق":"Close","اشتراك":"Subscribe","التنقل الرئيسي":"Main navigation","السلة":"Cart","القائمة":"Menu","بطاقات الدفع":"Payment cards","تغيير المظهر":"Change theme","لمسة أنوثة":"Lamset Anotha","مظهر المتجر":"Store theme","وسائل الدفع":"Payment methods","وسائل الدفع المدعومة":"Supported payment methods","ثواني — Thawani":"Thawani","عُمان نت — OmanNet":"OmanNet","مال — Maal":"Maal","ريال عماني":"Omani rial","أربعة أعمدة":"Four columns","عمودان":"Two columns","شبكة":"Grid","عمودي":"List","المفضلة":"Wishlist","إضافة للمفضلة":"Add to wishlist","إظهار/إخفاء":"Show/hide","ترقيم الصفحات":"Pagination","تقليل":"Decrease","زيادة":"Increase","مسار التنقل":"Breadcrumb","ابحثي باسم المنتج، اللون، المقاس أو SKU...":"Search by product name, color, size or SKU...","الاسم الكامل":"Full name","متسوقة بعباءة سوداء تحمل حقيبة لمسة أنوثة":"Woman in a black abaya holding a Lamset Anotha bag","الرسمي الأصلي":"Original official","العملة":"Currency","اليوم الوطني العُماني":"Omani National Day","بيج ناعم":"Soft beige","تم":"Done","تواصل عبر واتساب":"Chat on WhatsApp","توتي":"Berry","خوخي":"Peach","داكن":"Dark","ذهب شامبانيا":"Champagne gold","رمضان":"Ramadan","سيج":"Sage","فاتح":"Light","لافندر":"Lavender","ليلي فاخر":"Luxe night","وردي بودري":"Powder pink","أحذية":"Shoes","حقائب":"Bags","أكياس":"Shopping bags","اختيار اللون / المقاس":"Choose color / size","الأحدث أولاً":"Newest first","السعر: الأعلى أولاً":"Price: high to low","السعر: الأقل أولاً":"Price: low to high","الأقدم":"Oldest","الأكثر طلبًا":"Most requested","المميزة":"Featured","وصل حديثًا":"New arrivals","الكل":"All","التالي":"Next","السابق":"Previous","جديد":"New","سولد أوت":"Sold out","عرض المنتج":"View product","إضافة إلى السلة":"Add to cart","الأسعار بالريال العُماني":"Prices in Omani rial","الشروط والأحكام":"Terms & conditions","سياسة الخصوصية":"Privacy policy","خصم":"Discount","تتبع الطلب":"Track order","تخفيضات":"Sale","عروض حصرية":"Exclusive offers","لا تُفوَّت":"Don't miss out","تسوقي الآن":"Shop now","تصفحي المنتجات":"Browse products","تعديل السلة":"Edit cart","تقديم الطلب":"Place order","إتمام الطلب":"Checkout","العودة للمتجر":"Back to store","العودة للمنتجات":"Back to products","متابعة التسوق":"Continue shopping","سلتك فارغة حاليًا":"Your cart is currently empty","لا توجد منتجات لإتمام الطلب.":"There are no products to check out.","تصفحي المنتجات وأضيفي القطع التي أعجبتك.":"Browse the products and add the pieces you like.","اختاري الخيارات المتاحة.":"Choose from the available options.","اختاري اللون والمقاس لمعرفة التوفر.":"Choose a color and size to see availability.","تتبع الآن":"Track now","رقم الطلب":"Order number","رقم الهاتف":"Phone number","أدخل رقم الطلب ورقم الهاتف المستخدم عند الطلب.":"Enter the order number and the phone number used when ordering.","راجعي البيانات، وسيُحسب الشحن تلقائيًا حسب العنوان.":"Review your details; shipping will be calculated automatically based on the address.","إرسال الطلب لا يعني قبوله النهائي حتى تتم مراجعته وتأكيد توفر المنتجات والعنوان وطريقة الدفع والشحن.":"Submitting an order does not mean final acceptance until it is reviewed and the availability of products, the address, and the payment and shipping method are confirmed.","أؤكد أنني 18 سنة فأكثر، أو أن ولي أمري يعلم بتسجيلي ويوافق عليه":"I confirm that I am 18 or older, or that my guardian knows about my registration and agrees to it","أوافق على":"I agree to","بإنشاء الحساب، أنتِ توافقين على":"By creating an account, you agree to","و":"and","واتساب":"WhatsApp","تواصل معنا":"Contact us","من نحن":"About us","للاستفسار:":"For inquiries:","الأمان":"Security","الاستخدام المقبول":"Acceptable use","البيانات التي نجمعها":"Data we collect","التحديثات":"Updates","الدفع":"Payment","الشحن والإرجاع":"Shipping and returns","الطلبات":"Orders","القاصرون":"Minors","الكوكيز الضرورية":"Essential cookies","المراجعة والاسترداد":"Review and refund","المشاركة والحفظ":"Sharing and retention","المنتجات المستثناة":"Excluded products","المنتجات والأسعار":"Products and prices","إدارة الكوكيز":"Managing cookies","تفضيلات الموقع":"Site preferences","حالة المنتج":"Product condition","حقوق العميل":"Customer rights","خدمة العملاء":"Customer service","دقة العنوان":"Address accuracy","رسوم التوصيل":"Delivery fees","ساعات الرد":"Response hours","سبب الاستخدام":"Why we use data","سياسة الاسترجاع والاستبدال":"Returns and exchange policy","سياسة الشحن والتوصيل":"Shipping and delivery policy","سياسة الكوكيز":"Cookie policy","فحص الشحنة":"Checking your shipment","كوكيز التتبع والتسويق":"Tracking and marketing cookies","مدة الإرجاع":"Return period","مدة التوصيل":"Delivery time","هدفنا":"Our goal","الكوكيز ملفات صغيرة تُحفظ في متصفحك لتشغيل الموقع وتذكّر تفضيلاتك.":"Cookies are small files stored in your browser to run the site and remember your preferences.","المدة المعروضة تقديرية وتبدأ بعد تأكيد الطلب والدفع عند الحاجة، وقد تتأثر بعنوان العميل أو شركة الشحن أو الظروف الخارجة عن السيطرة.":"The displayed time is an estimate and starts after the order is confirmed and payment is made where required. It may be affected by the customer's address, the shipping company, or circumstances beyond our control.","الأسعار المعروضة بالريال العماني، وعند اختيار عملة أخرى تكون الأسعار تقريبية فقط ويتم الدفع بالريال العماني. نبذل جهدًا لعرض الصور والوصف والسعر والمخزون بدقة. يمكن تصحيح الخطأ الواضح أو إلغاء الطلب غير القابل للتنفيذ مع إشعار العميل.":"Prices are shown in Omani rial. If you select another currency, prices are approximate only and payment is made in Omani rial. We make an effort to show images, descriptions, prices and stock accurately. An obvious error may be corrected, or an order that cannot be fulfilled may be cancelled, with notice to the customer.","باستخدام المتجر أو إنشاء طلب، يوافق العميل على هذه الشروط والسياسات المرتبطة بها.":"By using the store or placing an order, the customer agrees to these terms and the related policies.","تشمل جلسة تسجيل الدخول وسلة المشتريات والحماية من الإرسال غير المصرح به. لا يعمل الموقع دونها، ولذلك لا تحتاج موافقتك.":"These include the login session, the shopping cart, and protection against unauthorized submissions. The site does not work without them, so they do not need your consent.","تطبق سياسة الشحن وسياسة الاسترجاع المنشورتان في الموقع كجزء من هذه الشروط.":"The shipping policy and returns policy published on the site apply as part of these terms.","تظهر الرسوم النهائية حسب المحافظة والولاية قبل تأكيد الطلب. إذا لم يظهر سعر متاح فلن يُعتمد التوصيل ويمكن اختيار الاستلام من المتجر.":"Final fees appear by governorate and wilayat before the order is confirmed. If no price is shown, delivery is not available for that address and store pickup can be chosen.","تظهر وسائل الدفع المفعلة فقط. يتحمل العميل مسؤولية صحة بياناته، ولا يطلب المتجر إرسال المفاتيح أو كلمات المرور عبر المحادثات.":"Only enabled payment methods are shown. The customer is responsible for the accuracy of their details, and the store does not ask you to send keys or passwords through chats.","تقديم تجربة شراء واضحة وسهلة، مع عرض السعر والمخزون وخيارات المنتج قبل إتمام الطلب.":"Providing a clear and easy shopping experience, showing the price, stock and product options before the order is completed.","تُعالج طلبات الإرجاع والاستبدال وفق السياسة النشطة الظاهرة في حساب العميل وحالة المنتج.":"Return and exchange requests are handled according to the active policy shown in the customer's account and the condition of the product.","عند وجود تلف ظاهر أو اختلاف، يرجى تصوير الشحنة والتواصل معنا فور الاستلام مع ذكر رقم الطلب.":"If there is visible damage or a difference, please photograph the shipment and contact us as soon as you receive it, mentioning the order number.","قد تشمل الاسم ورقم الهاتف والبريد والعنوان وبيانات الطلب والدفع وحالة الشحنة وسجلات الدخول التقنية. لا يخزن المتجر كلمات مرور حسابات Google أو Facebook.":"These may include name, phone number, email, address, order and payment details, shipment status, and technical login records. The store does not store Google or Facebook account passwords.","قد تُستثنى المنتجات التي لا يمكن إعادتها لأسباب صحية أو المنتجات المخصصة أو المستخدمة، ويظهر ذلك في وصف المنتج أو السياسة الفعالة.":"Products that cannot be returned for hygiene reasons, customized or used products may be excluded, as shown in the product description or the active policy.","قد تُشارك البيانات الضرورية مع مزود الدفع أو شركة الشحن عند استخدام خدماتهما. نحفظ البيانات للمدة اللازمة للتشغيل والمتطلبات المحاسبية والنظامية.":"Necessary data may be shared with the payment provider or shipping company when their services are used. We keep data for as long as needed for operations and for accounting and regulatory requirements.","قد نحدّث هذه الشروط عند تطوير الخدمة. يظهر تاريخ آخر تحديث في أسفل الصفحة.":"We may update these terms as the service develops. The date of the last update appears at the bottom of the page.","لا نستخدم كوكيز تتبع أو إعلانات خاصة بالمتجر. وقد تُحمَّل بعض العناصر البصرية، مثل رمز الريال العُماني، من خدمة خارجية، وقد تضع هذه الخدمة كوكيز خاصة بها. إذا أضفنا كوكيز تتبع أو إعلانات مستقبلًا، فلن تعمل إلا بعد موافقتك عبر البانر.":"We do not use tracking or advertising cookies of our own. Some visual elements, such as the Omani rial symbol, may be loaded from an external service, which may set its own cookies. If we add tracking or advertising cookies in the future, they will only run after your consent through the banner.","للاستفسار السريع عن المنتجات أو حالة الطلب استخدمي زر واتساب في الموقع.":"For quick questions about products or order status, use the WhatsApp button on the site.","لمسة أنوثة متجر عُماني للحقائب والأحذية والإكسسوارات والمنتجات النسائية المختارة.":"Lamset Anotha is an Omani store for handbags, shoes, accessories and selected women's products.","نجيب على الرسائل خلال ساعات عمل المتجر، وقد يستغرق الرد وقتًا أطول في أيام الضغط والإجازات.":"We reply to messages during store working hours, and replies may take longer on busy days and holidays.","نحفظ اختيارك للغة والثيم والعملة في متصفحك حتى يتذكرها الموقع في زيارتك القادمة.":"We save your language, theme and currency choice in your browser so the site remembers them on your next visit.","نستخدم البيانات لإنشاء الحساب وتنفيذ الطلب والتوصيل وإرسال الإشعارات ومنع الاحتيال وتحسين الخدمة والالتزام بالمتطلبات النظامية.":"We use data to create the account, fulfill orders and deliveries, send notifications, prevent fraud, improve the service and meet regulatory requirements.","نستخدم بياناتك بالقدر اللازم لتشغيل المتجر وتنفيذ الطلبات وخدمة العملاء وحماية الحسابات.":"We use your data only as needed to run the store, fulfill orders, serve customers and protect accounts.","نطبق ضوابط وصول وسجلات أمنية واتصالات مشفرة، ومع ذلك لا توجد خدمة إلكترونية خالية تمامًا من المخاطر.":"We apply access controls, security logs and encrypted connections; however, no electronic service is completely free of risk.","يتحمل العميل مسؤولية إدخال رقم هاتف وعنوان صحيحين. قد يتأخر الطلب عند تعذر التواصل أو نقص بيانات العنوان.":"The customer is responsible for entering a correct phone number and address. The order may be delayed if we cannot reach the customer or address details are missing.","يتم توصيل الطلبات إلى المناطق التي تظهر لها خدمة شحن متاحة أثناء إتمام الطلب.":"Orders are delivered to areas where a shipping service is shown as available during checkout.","يتم فحص الطلب والمنتج قبل الاعتماد. تُحدد طريقة الاسترداد بحسب وسيلة الدفع والسياسة المعتمدة، وقد تُخصم تكاليف الشحن عندما تكون على العميل.":"The order and product are inspected before approval. The refund method is determined by the payment method and the approved policy, and shipping costs may be deducted where they are the customer's responsibility.","يجب أن يكون المنتج بحالته الأصلية وغير مستخدم مع ملحقاته وتغليفه، ما لم يكن سبب الطلب عيبًا أو اختلافًا مثبتًا.":"The product must be in its original condition and unused, with its accessories and packaging, unless the reason for the request is a proven defect or difference.","يحق للعميل طلب الإرجاع أو الاستبدال خلال 7 أيام من تاريخ الاستلام.":"The customer may request a return or exchange within 7 days of receiving the order.","يسعدنا استقبال استفساراتك ومساعدتك في الطلبات والمنتجات.":"We are happy to receive your questions and help with orders and products.","يقبل المتجر تسجيل من هم دون 18 سنة بعد تأكيد أن ولي الأمر يعلم بالتسجيل ويوافق عليه. يمكن لولي الأمر طلب حذف بيانات القاصر بالتواصل معنا.":"The store accepts registration of people under 18 after confirmation that their guardian knows about the registration and agrees to it. A guardian can request deletion of a minor's data by contacting us.","يمكن التواصل معنا للاستفسار عن المنتجات والطلبات والشحن عبر القنوات الموضحة في الموقع.":"You can contact us about products, orders and shipping through the channels shown on the site.","يمكن طلب تصحيح بيانات الحساب أو الاستفسار عن استخدامها أو طلب حذف ما يمكن حذفه نظاميًا عبر التواصل معنا.":"You can request correction of account data, ask how it is used, or request deletion of whatever can legally be deleted by contacting us.","يمكن للعميل المسجل تقديم طلب من صفحة حسابه مع تحديد المنتج والسبب وإرفاق المعلومات المطلوبة.":"A registered customer can submit a request from their account page, specifying the product and the reason and attaching the required information.","يمكنك حذف الكوكيز أو منعها من إعدادات متصفحك، وقد يؤثر ذلك على عمل بعض أجزاء الموقع.":"You can delete or block cookies from your browser settings, which may affect how some parts of the site work.","يُمنع إساءة استخدام الموقع أو محاولة الوصول غير المصرح أو تقديم بيانات مضللة أو تنفيذ طلبات احتيالية.":"Misusing the site, attempting unauthorized access, providing misleading data or placing fraudulent orders is prohibited."};
  var AR = /[\u0600-\u06FF]/;
  var SKIP = /^(SCRIPT|STYLE|NOSCRIPT|TEXTAREA|CODE|PRE)$/;
  var ATTRS = ['placeholder', 'aria-label', 'title', 'alt'];
  var COLORS = { 'أسود': 'Black', 'اسود': 'Black', 'بني فاتح': 'Light brown', 'بني': 'Brown', 'بيج': 'Beige', 'أبيض': 'White', 'ابيض': 'White', 'أحمر': 'Red', 'احمر': 'Red', 'ذهبي': 'Gold', 'فضي': 'Silver', 'رمادي': 'Grey', 'أخضر': 'Green', 'أزرق': 'Blue', 'وردي': 'Pink', 'كحلي': 'Navy', 'عنابي': 'Burgundy', 'زيتي': 'Olive' };
  var MONTHS = { 'يناير': 'January', 'فبراير': 'February', 'مارس': 'March', 'أبريل': 'April', 'إبريل': 'April', 'مايو': 'May', 'يونيو': 'June', 'يوليو': 'July', 'أغسطس': 'August', 'سبتمبر': 'September', 'أكتوبر': 'October', 'نوفمبر': 'November', 'ديسمبر': 'December' };
  function plural(n, one, many) { return n + ' ' + (Number(n) === 1 ? one : many); }
  var PATTERNS = [
    [/^(\d+) منتج في السلة$/, function (m) { return plural(m[1], 'item', 'items') + ' in cart'; }],
    [/^(\d+) منتج بأسعار مخفضة — الكميات محدودة$/, function (m) { return plural(m[1], 'product', 'products') + ' on sale — limited quantities'; }],
    [/^(\d+) منتج$/, function (m) { return plural(m[1], 'product', 'products'); }],
    [/^عدد النتائج: (\d+)$/, function (m) { return m[1] + ' results'; }],
    [/^خصم (\d+)%$/, function (m) { return m[1] + '% off'; }],
    [/^وفري (\d+)%$/, function (m) { return 'Save ' + m[1] + '%'; }],
    [/^السجل التجاري: (.+)$/, function (m) { return 'Commercial registration: ' + m[1]; }],
    [/^رقم الترخيص: (.+)$/, function (m) { return 'License number: ' + m[1]; }],
    [/^آخر تحديث: (\d+) (\S+) (\d+)$/, function (m) { return MONTHS[m[2]] ? 'Last updated: ' + m[1] + ' ' + MONTHS[m[2]] + ' ' + m[3] : null; }],
    [/^(بني فاتح|أسود|اسود|بني|بيج|أبيض|ابيض|أحمر|احمر|ذهبي|فضي|رمادي|أخضر|أزرق|وردي|كحلي|عنابي|زيتي)(?:\s*(\d+))?$/, function (m) { return COLORS[m[1]] + (m[2] ? ' ' + m[2] : ''); }],
    [/^حقيب[ةه]\s+(.+)$/, function (m) { return AR.test(m[1]) ? null : 'Bag ' + m[1]; }],
    [/^حذاء سطحي\s+(.+)$/, function (m) { return AR.test(m[1]) ? null : 'Flat shoes ' + m[1]; }],
    [/^حذاء كعب\s+(.+)$/, function (m) { return AR.test(m[1]) ? null : 'Heels ' + m[1]; }],
    [/^حذاء بكعب\s+(.+)$/, function (m) { return AR.test(m[1]) ? null : 'Heels ' + m[1]; }],
    [/^حذاء رياضي\s+(.+)$/, function (m) { return AR.test(m[1]) ? null : 'Sneakers ' + m[1]; }],
    [/^محفظة\s+(.+)$/, function (m) { return AR.test(m[1]) ? null : 'Wallet ' + m[1]; }],
    [/^لا توجد منتجات مطابقة حاليًا\.?$/, function () { return 'No matching products right now.'; }],
    [/^حذاء\s+(.+)$/, function (m) { return AR.test(m[1]) ? null : 'Shoes ' + m[1]; }]
  ];
  function norm(s) { return s.replace(/\s+/g, ' ').trim(); }
  function currency(s) { return s.replace(/ر\.ع/g, 'OMR'); }
  function translate(s) {
    var k = norm(s);
    if (!k || !AR.test(k)) return null;
    var out = DICT[k];
    if (out === undefined) {
      for (var i = 0; i < PATTERNS.length; i++) {
        var m = k.match(PATTERNS[i][0]);
        if (m) { var r = PATTERNS[i][1](m); if (r) { out = r; break; } }
      }
    }
    return out === undefined ? null : out;
  }
  var texts = new Map();   // text node -> original value
  var attrs = new Map();   // element -> { attr: original }
  var busy = false;

  function doText(node) {
    var p = node.parentElement;
    if (!p || SKIP.test(p.tagName)) return;
    var v = node.nodeValue;
    var out = null;
    if (AR.test(v)) { out = translate(v); }
    if (out === null && v.indexOf('ر.ع') !== -1) { out = currency(v); }
    else if (out !== null) { out = currency(out); }
    if (out === null) return;
    var lead = v.match(/^\s*/)[0], trail = v.match(/\s*$/)[0];
    var nv = lead + out + trail;
    if (nv === v) return;
    if (!texts.has(node)) texts.set(node, v);
    node.nodeValue = nv;
  }
  function doAttrs(el) {
    for (var i = 0; i < ATTRS.length; i++) {
      var a = ATTRS[i], v = el.getAttribute && el.getAttribute(a);
      if (!v || !AR.test(v)) continue;
      var out = translate(v);
      if (out === null) continue;
      var rec = attrs.get(el) || {};
      if (!(a in rec)) rec[a] = v;
      attrs.set(el, rec);
      el.setAttribute(a, out);
    }
  }
  function walk(scope) {
    if (scope.nodeType === 3) { doText(scope); return; }
    if (scope.nodeType !== 1 && scope.nodeType !== 9 && scope.nodeType !== 11) return;
    if (scope.nodeType === 1 && SKIP.test(scope.tagName)) return;
    if (scope.nodeType === 1) doAttrs(scope);
    var w = document.createTreeWalker(scope, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT, null);
    var n;
    while ((n = w.nextNode())) {
      if (n.nodeType === 3) doText(n);
      else if (!SKIP.test(n.tagName)) doAttrs(n);
    }
  }
  function applyAll() {
    busy = true;
    try { walk(document.body); }
    finally { busy = false; }
    obs.takeRecords();
  }
  function restoreAll() {
    busy = true;
    try {
      texts.forEach(function (orig, node) { node.nodeValue = orig; });
      attrs.forEach(function (rec, el) { for (var a in rec) el.setAttribute(a, rec[a]); });
      texts.clear(); attrs.clear();
    } finally { busy = false; }
    obs.takeRecords();
  }
  var pending = null, queue = [];
  function flush() {
    pending = null;
    if (root.lang !== 'en') { queue = []; return; }
    busy = true;
    try { queue.forEach(function (n) { if (n.isConnected) walk(n); }); } finally { busy = false; }
    queue = [];
    obs.takeRecords();
  }
  var obs = new MutationObserver(function (recs) {
    if (busy || root.lang !== 'en') return;
    recs.forEach(function (r) {
      if (r.type === 'characterData') queue.push(r.target);
      else if (r.type === 'attributes') queue.push(r.target);
      else r.addedNodes.forEach(function (n) { queue.push(n); });
    });
    if (!pending) pending = requestAnimationFrame(flush);
  });
  function boot() {
    obs.observe(document.body, { childList: true, subtree: true, characterData: true, attributes: true, attributeFilter: ATTRS });
    if (root.lang === 'en') applyAll();
    new MutationObserver(function () {
      if (root.lang === 'en') applyAll(); else restoreAll();
    }).observe(root, { attributes: true, attributeFilter: ['lang'] });
    // بعض النصوص تُحقن بعد التحميل (سلة، عملة، لوحة المظهر)
    window.addEventListener('load', function () { if (root.lang === 'en') setTimeout(applyAll, 400); });
  }
  if (document.body) boot(); else document.addEventListener('DOMContentLoaded', boot);
})();
