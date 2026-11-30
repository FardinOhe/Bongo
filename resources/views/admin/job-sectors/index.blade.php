@extends('admin.layout')
@section('title', 'Job Sectors')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">Jobs shown in the “Job Sectors” section and on each country.</p>
        <a href="{{ route('admin.job-sectors.create') }}" class="inline-flex items-center gap-2 rounded-full bg-navy px-5 py-2.5 text-sm font-semibold text-white hover:bg-royal"><x-admin.icon name="plus" class="h-4 w-4" /> Add job sector</a>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-4 py-3">Order</th><th class="px-4 py-3">Job sector</th><th class="px-4 py-3">Icon</th><th class="px-4 py-3">Countries</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"><span class="sr-only">Actions</span></th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sectors as $s)
                        <tr class="hover:bg-slate-50 {{ $s->is_active ? '' : 'opacity-60' }}">
                            <td class="px-4 py-3 text-slate-500">{{ $s->sort_order }}</td>
                            <td class="px-4 py-3 font-semibold text-navy">{{ $s->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $s->icon }}</td>
                            <td class="px-4 py-3">{{ $s->countries->pluck('name')->join(', ') ?: '—' }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $s->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $s->is_active ? 'Visible' : 'Hidden' }}</span></td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <a href="{{ route('admin.job-sectors.edit', $s) }}" class="font-semibold text-royal hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.job-sectors.destroy', $s) }}" class="ml-3 inline" onsubmit="return confirm('Delete {{ $s->name }}? It will be removed from every country.')">
                                    @csrf @method('DELETE')
                                    <button class="font-semibold text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">No job sectors yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
