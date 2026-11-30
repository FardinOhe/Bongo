@props(['status'])
@php
    $styles = [
        'new' => 'bg-amber-100 text-amber-800 ring-amber-200',
        'contacted' => 'bg-sky-100 text-sky-800 ring-sky-200',
        'in_progress' => 'bg-violet-100 text-violet-800 ring-violet-200',
        'closed' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
    ];
@endphp
<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $styles[$status] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
    {{ \App\Models\Enquiry::STATUSES[$status] ?? ucfirst($status) }}
</span>
