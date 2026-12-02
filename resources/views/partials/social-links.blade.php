@if($instagram)
<a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
   style="display:inline-flex !important;align-items:center !important;justify-content:center !important;width:40px !important;height:40px !important;border-radius:999px !important;border:none !important;background:radial-gradient(circle at 30% 110%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%) !important;flex-shrink:0;">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" aria-hidden="true" style="display:block !important;"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="#ffffff" stroke="none"/></svg>
</a>
@endif
@if(config('storefront.brand.snapchat'))
<a href="{{ config('storefront.brand.snapchat') }}" target="_blank" rel="noopener noreferrer" aria-label="Snapchat"><svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2c-4 0-5.2 3-5.2 6.1v2.2c-.7.2-1.4-.8-2-.3-.9.6-.1 1.6 1.8 2.2-.7 2.6-2.1 3.9-4.2 4.3-.7.2-.4 1 .4 1.2l1.9.5.6 1.5c.2.4.7.2 1.4.1 2.1-.4 2.9 2.2 5.3 2.2s3.2-2.6 5.3-2.2c.7.1 1.2.3 1.4-.1l.6-1.5 1.9-.5c.8-.2 1.1-1 .4-1.2-2.1-.4-3.5-1.7-4.2-4.3 1.9-.6 2.7-1.6 1.8-2.2-.6-.5-1.3.5-2 .3V8.1C17.2 5 16 2 12 2Z"/></svg></a>
@endif
@if(config('storefront.brand.facebook'))
<a href="{{ config('storefront.brand.facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-9h3l.5-3.5h-3.5V7.3c0-1 .3-1.8 1.8-1.8H17V2.4c-.7-.1-1.5-.2-2.6-.2-2.6 0-4.4 1.6-4.4 4.6v2.7H7V13h3v9z"/></svg></a>
@endif
