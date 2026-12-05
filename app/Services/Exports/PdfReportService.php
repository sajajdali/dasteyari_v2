<?php

namespace App\Services\Exports;

use App\Models\ActivityLog;
use App\Models\CaseRequest;
use App\Models\Transaction;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfReportService
{
    public function requestReport(CaseRequest $request, ?User $actor = null): string
    {
        $html = view('pdf.request-report', ['request' => $request->load(['needy', 'needGroup', 'supports', 'transactions', 'events'])])->render();
        $pdf = Pdf::loadHTML($html)->setPaper('a4');
        $path = 'reports/request-'.$request->code.'-'.Str::random(4).'.pdf';
        Storage::disk('local')->put($path, $pdf->output());
        ActivityLog::query()->create([
            'user_id' => $actor?->id,
            'role' => $actor?->getRoleNames()->first(),
            'ip' => request()?->ip(),
            'category' => 'pdf',
            'subject_type' => 'request',
            'subject_id' => $request->id,
            'description' => 'دانلود گزارش کامل درخواست '.$request->code,
            'created_at' => now(),
        ]);

        return $path;
    }

    public function receipt(Transaction $tx, ?User $actor = null): string
    {
        $html = view('pdf.receipt', ['tx' => $tx])->render();
        $pdf = Pdf::loadHTML($html)->setPaper('a5');
        $path = 'receipts/'.$tx->code.'.pdf';
        Storage::disk('local')->put($path, $pdf->output());
        ActivityLog::query()->create([
            'user_id' => $actor?->id,
            'category' => 'pdf',
            'subject_type' => 'transaction',
            'subject_id' => $tx->id,
            'description' => 'دانلود رسید '.$tx->code,
            'created_at' => now(),
        ]);

        return $path;
    }
}
