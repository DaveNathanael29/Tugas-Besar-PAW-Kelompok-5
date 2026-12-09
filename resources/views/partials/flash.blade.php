@php
    $flashStyles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'info' => 'border-sky-200 bg-sky-50 text-sky-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'error' => 'border-rose-200 bg-rose-50 text-rose-800',
    ];
@endphp

@foreach ($flashStyles as $key => $style)
    @if (session($key))
        <div class="mb-4 flex items-start gap-3 rounded-xl border px-4 py-3 text-sm {{ $style }}" role="alert">
            <span class="mt-0.5 h-2 w-2 shrink-0 rounded-full bg-current"></span>
            <p class="flex-1">{{ session($key) }}</p>
            <button type="button" class="text-current/60 transition hover:text-current" onclick="this.closest('div').remove()" aria-label="Tutup">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    @endif
@endforeach
