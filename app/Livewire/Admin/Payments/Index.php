<?php

namespace App\Livewire\Admin\Payments;

use App\Models\Transaction;
use App\Services\Exports\ExcelExportService;
use App\Services\Finance\BankReconciliationService;
use App\Services\Finance\PaymentService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('پرداخت‌ها و تراکنش‌ها')]
class Index extends Component
{
    use WithFileUploads;

    public string $q = '';

    public string $status = '';

    public $bankFile = null;

    public ?array $reconcileResult = null;

    public string $manualRequestCode = '';

    public string $manualAmount = '';

    public string $manualPayer = '';

    public string $manualRef = '';

    public bool $needsSecond = false;

    public function reconcile(BankReconciliationService $svc): void
    {
        $this->validate(['bankFile' => 'required|file|mimes:csv,txt,xlsx']);
        $path = $this->bankFile->getRealPath();
        $rows = [];
        if (str_ends_with(strtolower($this->bankFile->getClientOriginalName()), '.csv') || str_ends_with(strtolower($this->bankFile->getClientOriginalName()), '.txt')) {
            $fh = fopen($path, 'r');
            $header = null;
            while (($data = fgetcsv($fh)) !== false) {
                if ($header === null) {
                    $header = array_map(fn ($h) => strtolower(trim((string) $h)), $data);

                    continue;
                }
                $row = array_combine($header, $data);
                if (! $row) {
                    continue;
                }
                $rows[] = [
                    'ref' => $row['ref'] ?? $row['reference'] ?? null,
                    'amount' => (int) enDigits((string) ($row['amount'] ?? $row['rial'] ?? 0)),
                    'date' => $row['date'] ?? $row['paid_at'] ?? null,
                ];
            }
            fclose($fh);
        }
        $this->reconcileResult = $svc->reconcile($rows, Auth::guard('admin')->user());
    }

    public function exportExcel(ExcelExportService $excel)
    {
        $rows = Transaction::query()->latest('id')->limit(500)->get()->map(fn ($t) => [
            $t->code, $t->kind, $t->amount, $t->status, $t->ref, (string) $t->paid_at, $t->manual ? 'manual' : 'auto',
        ])->all();
        $path = $excel->export(['code', 'kind', 'amount', 'status', 'ref', 'paid_at', 'manual'], $rows, 'payments', Auth::guard('admin')->user());

        return response()->download(storage_path('app/'.$path))->deleteFileAfterSend();
    }

    public function registerManual(PaymentService $payments): void
    {
        $request = \App\Models\CaseRequest::query()->where('code', trim($this->manualRequestCode))->first();
        if (! $request) {
            $this->addError('manualRequestCode', 'پرونده یافت نشد.');

            return;
        }
        $amountToman = (int) enDigits($this->manualAmount);
        $payments->manualPayment($request, [
            'amount' => $amountToman * 10,
            'payer_name' => $this->manualPayer,
            'ref' => $this->manualRef,
            'needs_second_approval' => $this->needsSecond,
            'way' => 'card',
        ], Auth::guard('admin')->user());
        $this->reset(['manualRequestCode', 'manualAmount', 'manualPayer', 'manualRef', 'needsSecond']);
        session()->flash('ok', 'پرداخت دستی ثبت شد.');
    }

    public function secondApprove(int $id, PaymentService $payments): void
    {
        $tx = Transaction::query()->findOrFail($id);
        $actor = Auth::guard('admin')->user();
        if ($tx->status !== 'pending_second_approval') {
            return;
        }
        if ((int) $tx->registered_by === (int) $actor->id) {
            $this->addError('second', 'ثبت‌کننده و تاییدکننده نمی‌توانند یک نفر باشند.');

            return;
        }
        $tx->update(['status' => 'ok', 'approved_by' => $actor->id, 'paid_at' => $tx->paid_at ?: now()]);
        $payments->allocateSuccessful($tx->refresh());
        session()->flash('ok', 'تایید ثانویه انجام شد.');
    }

    public function render()
    {
        $like = \Illuminate\Support\Facades\DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $items = Transaction::query()
            ->when($this->q !== '', fn ($q) => $q->where(function ($w) use ($like) {
                $w->where('code', $like, '%'.$this->q.'%')
                    ->orWhere('ref', $like, '%'.$this->q.'%')
                    ->orWhere('payer_name', $like, '%'.$this->q.'%');
            }))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->latest('id')
            ->limit(100)
            ->get();

        return view('livewire.admin.payments.index', [
            'items' => $items,
            'pendingSecond' => Transaction::query()->where('status', 'pending_second_approval')->count(),
        ]);
    }
}
