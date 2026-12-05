<?php

namespace App\Services\Exports;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExcelExportService
{
    /**
     * Simple CSV/Excel-compatible export (opens in Excel). Queued-ready path writes to storage.
     *
     * @param  array<int, array<int, scalar|null>>  $rows
     */
    public function export(array $headers, array $rows, string $basename, ?User $actor = null): string
    {
        $name = $basename.'-'.now()->format('Ymd-His').'-'.Str::random(4).'.csv';
        $path = 'exports/'.$name;
        $fh = fopen('php://temp', 'r+');
        fprintf($fh, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM for Excel
        fputcsv($fh, $headers);
        foreach ($rows as $row) {
            fputcsv($fh, $row);
        }
        rewind($fh);
        Storage::disk('local')->put($path, stream_get_contents($fh) ?: '');
        fclose($fh);

        ActivityLog::query()->create([
            'user_id' => $actor?->id,
            'role' => $actor?->getRoleNames()->first(),
            'ip' => request()?->ip(),
            'category' => 'export',
            'description' => 'خروجی اکسل: '.$name,
            'created_at' => now(),
        ]);

        return $path;
    }
}
