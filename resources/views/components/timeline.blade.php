@props(['events'])
<div style="display:grid;gap:10px">
    @forelse($events as $event)
        <div style="border:1px solid rgb(240, 241, 243);border-radius:12px;padding:12px;background:#fff">
            <div style="font-weight:700;font-size:13px">{{ config('actions.'.$event->action_key.'.label', $event->action_key) }}</div>
            @if($event->reason_text)
                <div style="font-size:12px;color:#64748b;margin-top:4px">دلیل: {{ $event->reason_text }}</div>
            @endif
            @if($event->description)
                <div style="font-size:13px;margin-top:6px">{{ $event->description }}</div>
            @endif
            <div style="font-size:11px;color:#94a3b8;margin-top:8px">
                {{ $event->actor_name }} — {{ $event->actor_role }}
                · {{ jdate($event->created_at, 'd F Y — H:i') }}
                @if($event->source) · {{ $event->source }} @endif
            </div>
        </div>
    @empty
        <div style="color:#64748b;font-size:13px">هنوز اقدامی ثبت نشده است.</div>
    @endforelse
</div>
