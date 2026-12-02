<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BackupRun;
use App\Services\StoreBackupService;
use Illuminate\Http\Request;

class BackupAdminController extends Controller
{
    public function __construct(private readonly StoreBackupService $backupService)
    {
    }

    public function index()
    {
        $backups = BackupRun::query()
            ->with('requester')
            ->latest()
            ->paginate(30);

        return view('admin.backups.index', compact('backups'));
    }

    public function requestBackup(Request $request)
    {
        $validated = $request->validate([
            'backup_type' => ['required', 'in:database,files,full'],
        ]);

        try {
            $run = $this->backupService->create($validated['backup_type'], auth()->id());
            return back()->with('success', 'تم إنشاء النسخة بنجاح: ' . $run->file_path);
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['backup' => 'تعذر إنشاء النسخة: ' . $e->getMessage()]);
        }
    }
}
