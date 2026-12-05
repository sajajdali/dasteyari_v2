<?php

namespace App\Livewire\Admin\Supporters;

use App\Models\CaseRequest;
use App\Models\Supporter;
use App\Services\Supporters\MediaPackService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('پروفایل پشتیبان')]
class Show extends Component
{
    public int $id;

    public function mount(int $id): void
    {
        $this->id = $id;
    }

    public function buildMediaPack(MediaPackService $svc)
    {
        $supporter = Supporter::query()->findOrFail($this->id);
        $request = CaseRequest::query()->whereIn('status', ['published', 'funding', 'funded'])->latest('id')->first();
        $path = $svc->build($supporter, null, $request, Auth::guard('admin')->user());

        return response()->download(Storage::disk('local')->path($path), basename($path));
    }

    public function render()
    {
        return view('livewire.admin.supporters.show', [
            'supporter' => Supporter::query()->findOrFail($this->id),
        ]);
    }
}
