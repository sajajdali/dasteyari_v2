<?php

namespace App\Livewire\Components;

use App\Models\Reason;
use App\Services\CaseEventService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ActionModal extends Component
{
    public bool $open = false;

    #[Locked]
    public string $actionKey = '';

    #[Locked]
    public string $subjectType = '';

    #[Locked]
    public int $subjectId = 0;

    public ?int $reasonId = null;

    public string $description = '';

    public bool $confirmed = false;

    public array $payload = [];

    public function openModal(string $actionKey, string $subjectType, int $subjectId): void
    {
        $this->actionKey = $actionKey;
        $this->subjectType = $subjectType;
        $this->subjectId = $subjectId;
        $this->reasonId = null;
        $this->description = '';
        $this->confirmed = false;
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function submit(CaseEventService $events): void
    {
        $config = config('actions')[$this->actionKey] ?? null;
        abort_unless($config, 404);

        $class = Relation::getMorphedModel($this->subjectType);
        /** @var Model $subject */
        $subject = $class::query()->findOrFail($this->subjectId);

        $payload = $this->payload;
        if (! empty($config['confirm'])) {
            $payload['confirmed'] = $this->confirmed;
        }

        $events->record(
            $this->actionKey,
            $subject,
            $this->reasonId,
            $this->description,
            $payload,
            source: request()->path(),
        );

        $this->open = false;
        $this->dispatch('action-recorded');
    }

    public function render()
    {
        $config = config('actions')[$this->actionKey] ?? [];
        $reasonList = $config['reason_list'] ?? null;

        return view('livewire.components.action-modal', [
            'title' => $config['label'] ?? 'اقدام',
            'subtitle' => '',
            'reasonList' => $reasonList,
            'reasons' => $reasonList
                ? Reason::query()->where('list_key', $reasonList)->where('active', true)->orderBy('order')->get()
                : collect(),
            'minNote' => (int) ($config['min_note'] ?? 0),
            'needsConfirm' => ! empty($config['confirm']),
        ]);
    }
}
