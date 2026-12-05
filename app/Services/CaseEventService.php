<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\CaseEvent;
use App\Models\Reason;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CaseEventService
{
    public function record(
        string $actionKey,
        Model $subject,
        ?int $reasonId = null,
        string $description = '',
        array $payload = [],
        string $source = 'panel',
        ?User $actor = null,
        string $actorType = 'staff',
    ): CaseEvent {
$config = (config('actions')[$actionKey] ?? null)
                    ?? throw new \InvalidArgumentException("اقدام ناشناخته: $actionKey");

        $minNote = (int) ($config['min_note'] ?? 15);
        if ($minNote > 0 && mb_strlen(trim($description)) < $minNote) {
            throw ValidationException::withMessages([
                'description' => "توضیح باید حداقل $minNote نویسه باشد.",
            ]);
        }

        $actor = $actor ?? auth('admin')->user() ?? auth()->user();
        if (($config['permission'] ?? null) && $actor) {
            abort_unless($actor->can($config['permission']), 403);
        }

        if (! empty($config['confirm']) && empty($payload['confirmed'])) {
            throw ValidationException::withMessages([
                'confirmed' => 'تیک تأیید الزامی است.',
            ]);
        }

        $reason = null;
        $reasonText = '';
        if ($reasonId) {
            $reason = Reason::query()->findOrFail($reasonId);
            if (! empty($config['reason_list']) && $reason->list_key !== $config['reason_list']) {
                throw ValidationException::withMessages([
                    'reason_id' => 'دلیل متعلق به فهرست این اقدام نیست.',
                ]);
            }
            if (! $reason->active) {
                throw ValidationException::withMessages([
                    'reason_id' => 'این دلیل غیرفعال است.',
                ]);
            }
            $reasonText = $reason->text;
        } elseif (! empty($config['reason_list'])) {
            throw ValidationException::withMessages([
                'reason_id' => 'انتخاب دلیل الزامی است.',
            ]);
        }

        $actorTypeResolved = $actor ? ($actor->kind === 'staff' ? 'staff' : $actor->kind) : ($actorType ?: 'system');

        return DB::transaction(function () use ($actionKey, $config, $subject, $reason, $reasonText, $description, $payload, $source, $actor, $actorTypeResolved) {
            $column = $config['column'] ?? null;
            $to = $config['to'] ?? null;
            $before = $subject->getAttributes();

            if ($to && $column && method_exists($subject, 'statusEnum')) {
                $this->assertTransition($subject, $to);
            }

            $handlerClass = 'App\\Actions\\'.str_replace(' ', '', ucwords(str_replace(['.', '_'], ' ', $actionKey))).'Handler';
            if (class_exists($handlerClass)) {
                app($handlerClass)->handle($subject, $payload, $config, $actor);
            } else {
                $this->applyDefaultTransition($subject, $column, $to, $payload);
            }

            $subject->refresh();
            $after = $subject->getAttributes();

            $event = CaseEvent::query()->create([
                'subject_type' => $subject->getMorphClass(),
                'subject_id' => $subject->getKey(),
                'action_key' => $actionKey,
                'reason_id' => $reason?->id,
                'reason_text' => $reasonText,
                'description' => $description,
                'actor_type' => $actorTypeResolved,
                'actor_id' => $actor?->id,
                'actor_name' => $actor?->name ?? $actor?->full_name,
                'actor_role' => $actor?->getRoleNames()->first(),
                'ip' => request()?->ip(),
                'user_agent' => request()?->userAgent(),
                'source' => $source,
                'before' => $before,
                'after' => $after,
                'payload' => $payload,
                'created_at' => now(),
            ]);

            ActivityLog::query()->create([
                'user_id' => $actor?->id,
                'role' => $actor?->getRoleNames()->first(),
                'ip' => request()?->ip(),
                'category' => 'action',
                'subject_type' => $subject->getMorphClass(),
                'subject_id' => $subject->getKey(),
                'description' => ($config['label'] ?? $actionKey).': '.$description,
                'created_at' => now(),
            ]);

            DB::afterCommit(function () use ($actionKey, $subject, $event) {
                // notifications / SMS dispatched by listeners
            });

            return $event;
        });
    }

    private function assertTransition(Model $subject, string $to): void
    {
        if ($to === 'restore' || ! method_exists($subject, 'statusEnum')) {
            return;
        }
        $current = $subject->statusEnum();
        try {
            $target = $current::from($to);
        } catch (\ValueError) {
            return;
        }
        if (! in_array($target, $current->allowed(), true)) {
            throw ValidationException::withMessages([
                'status' => "گذار از {$current->label()} به {$target->label()} مجاز نیست.",
            ]);
        }
    }

    private function applyDefaultTransition(Model $subject, ?string $column, ?string $to, array $payload): void
    {
        if (! $column || ! $to) {
            return;
        }
        if ($to === 'restore') {
            $prev = $subject->meta['status_before_halt'] ?? 'pending_review';
            $subject->update([$column => $prev]);

            return;
        }
        if ($to === 'halted') {
            $meta = $subject->meta ?? [];
            $meta['status_before_halt'] = $subject->{$column};
            $subject->update([$column => 'halted', 'meta' => $meta] + array_filter([
                'halted_until' => $payload['halted_until'] ?? null,
            ]));

            return;
        }
        $subject->update([$column => $to]);
    }
}
