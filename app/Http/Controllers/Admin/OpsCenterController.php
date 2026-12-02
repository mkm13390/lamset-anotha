<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class OpsCenterController extends Controller
{
    public function index(Request $request): View
    {
        $date = trim((string) $request->query('date', now()->toDateString()));

        try {
            $date = \Carbon\Carbon::parse($date)->toDateString();
        } catch (Throwable) {
            $date = now()->toDateString();
        }

        $health = $this->health();
        $notifications = $this->notifications();
        $dailyClose = $this->dailyClose($date);
        $backups = $this->backupList();

        return view('admin.ops.index', compact(
            'date',
            'health',
            'notifications',
            'dailyClose',
            'backups'
        ));
    }

    public function backup(): BinaryFileResponse
    {
        @set_time_limit(0);

        $directory = storage_path('app/lamset-backups');

        if (! is_dir($directory)) {
            mkdir($directory, 0750, true);
        }

        $snapshot = [
            'meta' => [
                'created_at' => now()->toIso8601String(),
                'app_name' => config('app.name'),
                'app_env' => config('app.env'),
                'laravel_version' => app()->version(),
                'note' => 'Lamset Anotha protected backup. The .env file is intentionally excluded.',
            ],
            'database' => [],
            'important_files' => [],
        ];

        $tableRows = DB::select('SHOW TABLES');

        foreach ($tableRows as $tableRow) {
            $values = array_values((array) $tableRow);
            $table = (string) ($values[0] ?? '');

            if ($table === '') {
                continue;
            }

            $snapshot['database'][$table] = DB::table($table)
                ->get()
                ->map(fn ($row) => (array) $row)
                ->all();
        }

        $importantFiles = [
            'routes/web.php',
            'config/storefront.php',
            'composer.json',
            'resources/views/admin/dashboard.blade.php',
            'resources/views/welcome.blade.php',
            'resources/views/layouts/store.blade.php',
            'app/Services/FinanceService.php',
            'app/Services/PosPaymentService.php',
            'app/Http/Controllers/Admin/PosShiftController.php',
            'app/Http/Controllers/Admin/ProductController.php',
            'app/Http/Controllers/Admin/AccountTransferController.php',
        ];

        foreach ($importantFiles as $relative) {
            $path = base_path($relative);

            if (is_file($path)) {
                $snapshot['important_files'][$relative] = file_get_contents($path);
            }
        }

        $filename = 'lamset-backup-' . now()->format('Ymd-His') . '.json';
        $path = $directory . DIRECTORY_SEPARATOR . $filename;

        $json = json_encode(
            $snapshot,
            JSON_PRETTY_PRINT
            | JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_INVALID_UTF8_SUBSTITUTE
        );

        if ($json === false || file_put_contents($path, $json, LOCK_EX) === false) {
            abort(500, 'تعذر إنشاء النسخة الاحتياطية.');
        }

        @chmod($path, 0640);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/json; charset=UTF-8',
        ]);
    }

    public function downloadBackup(string $file): BinaryFileResponse
    {
        $file = basename($file);

        if (! preg_match('/^lamset-backup-[0-9]{8}-[0-9]{6}\.json$/', $file)) {
            abort(404);
        }

        $path = storage_path('app/lamset-backups/' . $file);

        abort_unless(is_file($path), 404);

        return response()->download($path, $file, [
            'Content-Type' => 'application/json; charset=UTF-8',
        ]);
    }

    private function health(): array
    {
        $checks = [];

        try {
            DB::select('SELECT 1');
            $checks[] = ['name' => 'قاعدة البيانات', 'ok' => true, 'detail' => 'الاتصال يعمل'];
        } catch (Throwable $e) {
            $checks[] = ['name' => 'قاعدة البيانات', 'ok' => false, 'detail' => $e->getMessage()];
        }

        $checks[] = [
            'name' => 'APP_KEY',
            'ok' => filled(config('app.key')),
            'detail' => filled(config('app.key')) ? 'موجود' : 'غير موجود',
        ];

        $checks[] = [
            'name' => 'مجلد التخزين',
            'ok' => is_writable(storage_path()),
            'detail' => is_writable(storage_path()) ? 'قابل للكتابة' : 'غير قابل للكتابة',
        ];

        $failedJobs = 0;

        try {
            if (Schema::hasTable('failed_jobs')) {
                $failedJobs = DB::table('failed_jobs')->count();
            }
        } catch (Throwable) {
            $failedJobs = 0;
        }

        $checks[] = [
            'name' => 'المهام الفاشلة',
            'ok' => $failedJobs === 0,
            'detail' => (string) $failedJobs,
        ];

        return [
            'checks' => $checks,
            'recent_errors' => $this->lastErrors(),
        ];
    }

    private function notifications(): array
    {
        $items = [];

        $items[] = [
            'label' => 'طلبات جديدة',
            'count' => $this->countWhere('orders', function ($q) {
                if (Schema::hasColumn('orders', 'status')) {
                    $q->where('status', 'pending');
                }
            }),
            'href' => url('/admin/orders'),
        ];

        $reorder = 0;
        $out = 0;

        try {
            if (Schema::hasTable('product_variant_stocks')) {
                $needed = [
                    'quantity',
                    'reserved_quantity',
                    'damaged_quantity',
                    'sample_quantity',
                    'reorder_level',
                ];

                $hasAll = collect($needed)->every(
                    fn ($column) => Schema::hasColumn('product_variant_stocks', $column)
                );

                if ($hasAll) {
                    $reorder = DB::table('product_variant_stocks')
                        ->where('reorder_level', '>', 0)
                        ->whereRaw(
                            'quantity <= reserved_quantity + damaged_quantity + sample_quantity + reorder_level'
                        )
                        ->count();

                    $out = DB::table('product_variant_stocks')
                        ->whereRaw(
                            'quantity <= reserved_quantity + damaged_quantity + sample_quantity'
                        )
                        ->count();
                }
            }
        } catch (Throwable) {
            $reorder = 0;
            $out = 0;
        }

        $items[] = [
            'label' => 'تنبيهات إعادة الطلب',
            'count' => $reorder,
            'href' => url('/admin/inventory/alerts'),
        ];

        $items[] = [
            'label' => 'أصناف نافدة',
            'count' => $out,
            'href' => url('/admin/inventory/stock-management'),
        ];

        $openShifts = 0;

        try {
            if (Schema::hasTable('pos_shifts')) {
                $query = DB::table('pos_shifts');

                if (Schema::hasColumn('pos_shifts', 'closed_at')) {
                    $query->whereNull('closed_at');
                } elseif (Schema::hasColumn('pos_shifts', 'status')) {
                    $query->where('status', 'open');
                }

                $openShifts = $query->count();
            }
        } catch (Throwable) {
            $openShifts = 0;
        }

        $items[] = [
            'label' => 'ورديات مفتوحة',
            'count' => $openShifts,
            'href' => url('/admin/pos/shifts'),
        ];

        $pendingReturns = 0;

        try {
            foreach (['return_requests', 'returns'] as $table) {
                if (! Schema::hasTable($table)) {
                    continue;
                }

                $query = DB::table($table);

                if (Schema::hasColumn($table, 'status')) {
                    $query->whereIn('status', ['pending', 'requested', 'new']);
                }

                $pendingReturns = $query->count();
                break;
            }
        } catch (Throwable) {
            $pendingReturns = 0;
        }

        $items[] = [
            'label' => 'مرتجعات معلقة',
            'count' => $pendingReturns,
            'href' => url('/admin/returns'),
        ];


        // إشعار حجوزات المنتجات الجديدة
        if (
            Schema::hasTable('product_reservations') &&
            Schema::hasColumn('product_reservations', 'status')
        ) {
            $pendingReservations = DB::table('product_reservations')
                ->where('status', 'pending_approval')
                ->count();

            if ($pendingReservations > 0) {
                $items[] = [
                    'label' => 'حجوزات منتجات جديدة',
                    'count' => $pendingReservations,
                    'href' => route('admin.product-reservations.index'),
                ];
            }
        }

        return $items;
    }

    private function dailyClose(string $date): array
    {
        $online = $this->sumForDate(
            'orders',
            'total',
            $date,
            $this->dateColumn('orders', ['created_at']),
            function ($q) {
                if (Schema::hasColumn('orders', 'status')) {
                    $q->whereNotIn('status', ['cancelled', 'canceled']);
                }
            }
        );

        $posColumn = $this->firstExistingColumn('pos_sales', [
            'total',
            'grand_total',
            'net_total',
        ]);

        $posGross = $posColumn
            ? $this->sumForDate(
                'pos_sales',
                $posColumn,
                $date,
                $this->dateColumn('pos_sales', ['created_at']),
                function ($q) {
                    if (Schema::hasColumn('pos_sales', 'status')) {
                        $q->whereNotIn('status', ['voided', 'cancelled', 'canceled']);
                    }
                }
            )
            : 0.0;

        $refunds = $this->sumForDate(
            'pos_sale_payments',
            'refunded_amount',
            $date,
            $this->dateColumn('pos_sale_payments', ['created_at'])
        );

        $cash = $this->paymentNet($date, ['cash']);
        $card = $this->paymentNet($date, ['card']);
        $transfer = $this->paymentNet($date, ['bank_transfer', 'transfer']);
        $other = $this->paymentNet($date, ['other']);

        $expenseDateColumn = $this->dateColumn('expenses', [
            'expense_date',
            'date',
            'created_at',
        ]);

        $expenses = $this->sumForDate(
            'expenses',
            'amount',
            $date,
            $expenseDateColumn
        );

        $cashRegisters = collect();

        try {
            if (Schema::hasTable('cash_registers')) {
                $cashRegisters = DB::table('cash_registers')
                    ->orderBy('name')
                    ->get()
                    ->map(function ($row) {
                        return [
                            'name' => $row->name ?? 'خزينة',
                            'type' => $row->type ?? 'cash',
                            'balance' => (float) ($row->current_balance ?? 0),
                        ];
                    });
            }
        } catch (Throwable) {
            $cashRegisters = collect();
        }

        $netSales = round($online + $posGross - $refunds, 3);
        $netAfterExpenses = round($netSales - $expenses, 3);

        return [
            'online_sales' => round($online, 3),
            'pos_gross' => round($posGross, 3),
            'refunds' => round($refunds, 3),
            'cash' => round($cash, 3),
            'card' => round($card, 3),
            'transfer' => round($transfer, 3),
            'other' => round($other, 3),
            'expenses' => round($expenses, 3),
            'net_sales' => $netSales,
            'net_after_expenses' => $netAfterExpenses,
            'cash_registers' => $cashRegisters,
        ];
    }

    private function paymentNet(string $date, array $methods): float
    {
        try {
            if (
                ! Schema::hasTable('pos_sale_payments')
                || ! Schema::hasColumn('pos_sale_payments', 'amount')
                || ! Schema::hasColumn('pos_sale_payments', 'payment_method')
            ) {
                return 0.0;
            }

            $dateColumn = $this->dateColumn('pos_sale_payments', ['created_at']);

            if (! $dateColumn) {
                return 0.0;
            }

            $query = DB::table('pos_sale_payments')
                ->whereDate($dateColumn, $date)
                ->whereIn('payment_method', $methods);

            $amount = (float) (clone $query)->sum('amount');
            $refunded = Schema::hasColumn('pos_sale_payments', 'refunded_amount')
                ? (float) (clone $query)->sum('refunded_amount')
                : 0.0;

            return max($amount - $refunded, 0);
        } catch (Throwable) {
            return 0.0;
        }
    }

    private function sumForDate(
        string $table,
        string $amountColumn,
        string $date,
        ?string $dateColumn,
        ?callable $callback = null
    ): float {
        try {
            if (
                ! Schema::hasTable($table)
                || ! Schema::hasColumn($table, $amountColumn)
                || ! $dateColumn
            ) {
                return 0.0;
            }

            $query = DB::table($table)->whereDate($dateColumn, $date);

            if ($callback) {
                $callback($query);
            }

            return (float) $query->sum($amountColumn);
        } catch (Throwable) {
            return 0.0;
        }
    }

    private function countWhere(string $table, callable $callback): int
    {
        try {
            if (! Schema::hasTable($table)) {
                return 0;
            }

            $query = DB::table($table);
            $callback($query);

            return (int) $query->count();
        } catch (Throwable) {
            return 0;
        }
    }

    private function firstExistingColumn(string $table, array $columns): ?string
    {
        try {
            if (! Schema::hasTable($table)) {
                return null;
            }

            foreach ($columns as $column) {
                if (Schema::hasColumn($table, $column)) {
                    return $column;
                }
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    private function dateColumn(string $table, array $candidates): ?string
    {
        return $this->firstExistingColumn($table, $candidates);
    }

    private function backupList(): array
    {
        $files = glob(storage_path('app/lamset-backups/lamset-backup-*.json')) ?: [];

        $list = [];

        foreach ($files as $path) {
            $list[] = [
                'name' => basename($path),
                'size' => (int) filesize($path),
                'modified' => (int) filemtime($path),
            ];
        }

        usort($list, fn ($a, $b) => $b['modified'] <=> $a['modified']);

        return array_slice($list, 0, 15);
    }

    private function lastErrors(): array
    {
        $path = storage_path('logs/laravel.log');

        if (! is_file($path)) {
            return [];
        }

        $handle = @fopen($path, 'rb');

        if (! $handle) {
            return [];
        }

        $size = filesize($path) ?: 0;
        $read = min($size, 250000);

        if ($read > 0) {
            fseek($handle, -$read, SEEK_END);
        }

        $chunk = stream_get_contents($handle) ?: '';
        fclose($handle);

        $lines = preg_split('/\R/', $chunk) ?: [];
        $errors = array_values(array_filter($lines, function ($line) {
            return str_contains($line, '.ERROR') || str_contains($line, 'ERROR:');
        }));

        return array_slice($errors, -5);
    }
}
