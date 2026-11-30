@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
    @php
        $cards = [
            ['label' => 'New enquiries', 'value' => $stats['new'], 'note' => 'waiting for a reply', 'route' => route('admin.enquiries.index', ['status' => 'new']), 'accent' => true],
            ['label' => 'Enquiries today', 'value' => $stats['today'], 'note' => now()->format('d M Y'), 'route' => route('admin.enquiries.index')],
            ['label' => 'All enquiries', 'value' => $stats['enquiries'], 'note' => 'since launch', 'route' => route('admin.enquiries.index')],
            ['label' => 'Active countries', 'value' => $stats['countries'], 'note' => $stats['jobSectors'].' job sectors · '.$stats['services'].' services', 'route' => route('admin.countries.index')],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $c)
            <a href="{{ $c['route'] }}" class="rounded-2xl p-5 shadow-sm ring-1 transition hover:-translate-y-0.5 hover:shadow-md {{ ! empty($c['accent']) ? 'bg-navy text-white ring-navy' : 'bg-white text-navy ring-slate-200' }}">
                <p class="text-sm font-semibold {{ ! empty($c['accent']) ? 'text-gold' : 'text-slate-500' }}">{{ $c['label'] }}</p>
                <p class="mt-2 text-4xl font-extrabold">{{ $c['value'] }}</p>
                <p class="mt-1 text-xs {{ ! empty($c['accent']) ? 'text-white/70' : 'text-slate-500' }}">{{ $c['note'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 xl:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold text-navy">Latest enquiries</h2>
                <a href="{{ route('admin.enquiries.index') }}" class="text-sm font-semibold text-royal hover:underline">View all →</a>
            </div>
            @if ($latest->isEmpty())
                <p class="rounded-xl bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">No enquiries yet. They appear here when visitors submit the contact form.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="py-2 pr-3">Name</th><th class="py-2 pr-3">Destination / job</th><th class="py-2 pr-3">Status</th><th class="py-2">Received</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($latest as $e)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-2.5 pr-3"><a href="{{ route('admin.enquiries.show', $e) }}" class="font-semibold text-navy hover:text-royal">{{ $e->name }}</a><div class="text-xs text-slate-500">{{ $e->phone }}</div></td>
                                    <td class="py-2.5 pr-3">{{ $e->destination }}@if($e->job)<span class="text-slate-500"> · {{ $e->job }}</span>@endif</td>
                                    <td class="py-2.5 pr-3"><x-admin.status-badge :status="$e->status" /></td>
                                    <td class="whitespace-nowrap py-2.5 text-slate-500">{{ $e->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="space-y-6">
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-4 text-lg font-bold text-navy">By status</h2>
                <ul class="space-y-2.5">
                    @foreach (\App\Models\Enquiry::STATUSES as $key => $label)
                        <li class="flex items-center justify-between">
                            <a href="{{ route('admin.enquiries.index', ['status' => $key]) }}"><x-admin.status-badge :status="$key" /></a>
                            <span class="font-bold text-navy">{{ $byStatus[$key] ?? 0 }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-4 text-lg font-bold text-navy">Top destinations</h2>
                @forelse ($topDestinations as $d)
                    @php($pct = $stats['enquiries'] ? round($d->total / $stats['enquiries'] * 100) : 0)
                    <div class="mb-3">
                        <div class="flex justify-between text-sm"><span class="font-semibold text-navy">{{ $d->destination }}</span><span class="text-slate-500">{{ $d->total }}</span></div>
                        <div class="mt-1 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-gold" style="width: {{ $pct }}%"></div></div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No data yet.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
