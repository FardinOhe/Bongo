@extends('admin.layout')
@section('title', 'Enquiries')

@section('content')
    <form method="GET" class="mb-5 grid gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:grid-cols-[1fr_auto_auto_auto_auto]">
        <label class="relative">
            <span class="sr-only">Search</span>
            <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, email, phone, job, message…"
                   class="w-full rounded-xl border border-slate-300 py-2.5 pl-9 pr-3 text-sm focus:border-royal focus:outline-none focus:ring-2 focus:ring-royal/20">
        </label>
        <select name="status" aria-label="Status" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">All statuses</option>
            @foreach ($statuses as $k => $l)<option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $l }}</option>@endforeach
        </select>
        <select name="destination" aria-label="Destination" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">All destinations</option>
            @foreach ($destinations as $d)<option value="{{ $d }}" @selected(($filters['destination'] ?? '') === $d)>{{ $d }}</option>@endforeach
        </select>
        <button class="rounded-xl bg-navy px-5 py-2.5 text-sm font-semibold text-white hover:bg-royal">Filter</button>
        <a href="{{ route('admin.enquiries.export', request()->query()) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-navy hover:border-navy">
            <x-admin.icon name="download" class="h-4 w-4" /> Export CSV
        </a>
    </form>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        @if ($enquiries->isEmpty())
            <p class="px-4 py-12 text-center text-sm text-slate-500">No enquiries found.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Name / contact</th>
                            <th class="px-4 py-3">Destination</th>
                            <th class="px-4 py-3">Job / service</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Received</th>
                            <th class="px-4 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($enquiries as $e)
                            <tr class="{{ $e->status === 'new' ? 'bg-amber-50/40' : '' }} hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.enquiries.show', $e) }}" class="font-semibold text-navy hover:text-royal">{{ $e->name }}</a>
                                    <div class="text-xs text-slate-500">{{ $e->phone }} · {{ $e->email }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $e->destination }}</td>
                                <td class="px-4 py-3">{{ $e->job ?: '—' }}<div class="text-xs text-slate-500">{{ $e->service }}</div></td>
                                <td class="px-4 py-3"><x-admin.status-badge :status="$e->status" /></td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-500" title="{{ $e->created_at }}">{{ $e->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-4 py-3 text-right"><a href="{{ route('admin.enquiries.show', $e) }}" class="font-semibold text-royal hover:underline">Open</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-5">{{ $enquiries->links() }}</div>
@endsection
