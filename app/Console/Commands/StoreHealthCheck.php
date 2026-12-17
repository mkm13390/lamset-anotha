<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class StoreHealthCheck extends Command
{
    protected $signature = 'store:health-check';

    protected $description = 'يفحص صفحات المتجر الأساسية ويرسل تنبيهاً عند فشل أي منها';

    private const PATHS = ['/', '/products', '/cart', '/checkout', '/login'];

    public function handle(): int
    {
        $base = rtrim((string) config('app.url'), '/');
        $failures = [];

        foreach (self::PATHS as $path) {
            try {
                $response = Http::timeout(15)->withoutRedirecting()->get($base . $path);
                $status = $response->status();
            } catch (\Throwable $e) {
                $status = 0;
            }

            if ($status === 0 || $status >= 400) {
                $failures[] = "{$path} → " . ($status ?: 'لا استجابة');
            }
        }

        if (! $failures) {
            $this->info('كل الصفحات تعمل.');

            return self::SUCCESS;
        }

        $message = "فشل فحص المتجر ({$base}):\n- " . implode("\n- ", $failures);
        Log::error($message);
        $this->error($message);

        // لا نرسل أكثر من تنبيه واحد في الساعة لتجنب الإزعاج.
        $to = env('HEALTH_ALERT_EMAIL');

        if ($to && Cache::add('store-health-alert-sent', 1, 3600)) {
            try {
                Mail::raw($message, fn ($mail) => $mail->to($to)->subject('تنبيه: خلل في المتجر'));
            } catch (\Throwable $e) {
                Log::error('تعذر إرسال تنبيه الفحص: ' . $e->getMessage());
            }
        }

        return self::FAILURE;
    }
}
