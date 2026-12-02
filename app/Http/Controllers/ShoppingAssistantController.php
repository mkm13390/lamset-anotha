<?php
namespace App\Http\Controllers;

use App\Services\ShoppingAssistant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ShoppingAssistantController extends Controller
{
    public function __invoke(Request $request, ShoppingAssistant $assistant)
    {
        abort_unless($assistant->enabled(),503,'مساعد التسوق غير متاح حاليًا.');
        $data = $request->validate([
            'message'=>['required','string','max:600'],
            'history'=>['sometimes','array','max:4'],
            'history.*'=>['string','max:600'],
            'compare_ids'=>['sometimes','array','min:2','max:3'],
            'compare_ids.*'=>['required','integer','min:1','distinct'],
        ]);
        try {
            if (!empty($data['compare_ids'])) {
                return response()->json($assistant->compare($data['compare_ids']));
            }
            // Global bounded allowance is atomic with cache drivers that support Laravel locks.
            $allowed = Cache::lock('shopping-assistant-budget-lock',5)->block(2,function () {
                $key = 'shopping-assistant-requests:'.now()->format('Y-m-d');
                $count = (int)Cache::get($key,0);
                if ($count >= max(0,(int)config('shopping_assistant.daily_request_limit',300))) return false;
                Cache::put($key,$count+1,now()->endOfDay());
                return true;
            });
            if (!$allowed) return response()->json(['message'=>'وصل مساعد التسوق إلى حد الطلبات اليوم. يمكنك متابعة البحث في المتجر أو التواصل معنا.'],429);
            $plan = $assistant->plan($data['message'],$data['history'] ?? []);
            return response()->json($assistant->answer($plan));
        } catch (\Throwable $exception) {
            // Do not record customer messages, provider response bodies or API keys.
            Log::warning('Shopping assistant unavailable',['exception_type'=>get_class($exception)]);
            return response()->json(['message'=>'المساعد غير متاح مؤقتًا. يمكنك البحث في المنتجات أو التواصل مع المتجر.'],503);
        }
    }
}
