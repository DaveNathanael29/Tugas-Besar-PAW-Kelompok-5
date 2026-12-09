@props(['label', 'value', 'hint' => null, 'tone' => 'emerald'])

@php
    $tones = [
        'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
        'sky' => 'bg-sky-50 text-sky-600 ring-sky-100',
        'amber' => 'bg-amber-50 text-amber-600 ring-amber-100',
        'rose' => 'bg-rose-50 text-rose-600 ring-rose-100',
        'slate' => 'bg-slate-100 text-slate-600 ring-slate-200',
    ];
@endphp

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl ring-1 ring-inset {{ $tones[$tone] ?? $tones['slate'] }}">
            <span class="h-2 w-2 rounded-full bg-current"></span>
        </span>
    </div>
    <p class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
    @if ($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
