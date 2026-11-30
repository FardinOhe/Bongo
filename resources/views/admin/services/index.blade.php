@extends('admin.layout')
@section('title', 'Services')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">Cards in the “Our Services” section of the website.</p>
        <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-2 rounded-full bg-navy px-5 py-2.5 text-sm font-semibold text-white hover:bg-royal"><x-admin.icon name="plus" class="h-4 w-4" /> Add service</a>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        @forelse ($services as $s)
            <article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 {{ $s->is_active ? '' : 'opacity-60' }}">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-navy">{{ $s->title }}</h2>
                        <p class="text-sm text-slate-600">{{ $s->summary }}</p>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $s->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $s->is_active ? 'Visible' : 'Hidden' }}</span>
                </div>
                <ul class="mt-3 list-inside list-disc text-sm text-slate-600">
                    @foreach ((array) $s->details as $d)<li>{{ $d }}</li>@endforeach
                </ul>
                <p class="mt-3 text-xs text-slate-400">Icon: {{ $s->icon }} · order {{ $s->sort_order }}</p>
                <div class="mt-4 flex items-center gap-4">
                    <a href="{{ route('admin.services.edit', $s) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-royal hover:underline"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
                    <form method="POST" action="{{ route('admin.services.destroy', $s) }}" onsubmit="return confirm('Delete {{ $s->title }}?')">
                        @csrf @method('DELETE')
                        <button class="inline-flex items-center gap-1.5 text-sm font-semibold text-red-600 hover:underline"><x-admin.icon name="trash" class="h-4 w-4" /> Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="rounded-2xl bg-white p-8 text-center text-sm text-slate-500 md:col-span-2">No services yet.</p>
        @endforelse
    </div>
@endsection
