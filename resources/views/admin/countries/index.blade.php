@extends('admin.layout')
@section('title', 'Countries')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">Destination countries shown on the website. Lower “order” numbers appear first.</p>
        <a href="{{ route('admin.countries.create') }}" class="inline-flex items-center gap-2 rounded-full bg-navy px-5 py-2.5 text-sm font-semibold text-white hover:bg-royal"><x-admin.icon name="plus" class="h-4 w-4" /> Add country</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($countries as $c)
            @php($img = str_starts_with($c->image, 'photo-') ? 'https://images.unsplash.com/'.$c->image.'?auto=format&fit=crop&w=600&h=300&q=60' : $c->image)
            <article class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 {{ $c->is_active ? '' : 'opacity-60' }}">
                <img src="{{ $img }}" alt="" class="h-32 w-full bg-slate-200 object-cover" loading="lazy">
                <div class="p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-bold text-navy">{{ $c->name }}</h2>
                            <p class="text-xs text-slate-500">{{ $c->capital }} · {{ $c->currency }}</p>
                        </div>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $c->is_active ? 'Visible' : 'Hidden' }}</span>
                    </div>
                    <p class="mt-2 text-sm text-slate-600">{{ $c->job_sectors_count }} job sector{{ $c->job_sectors_count === 1 ? '' : 's' }} · order {{ $c->sort_order }}</p>
                    <div class="mt-4 flex items-center gap-4">
                        <a href="{{ route('admin.countries.edit', $c) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-royal hover:underline"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
                        <form method="POST" action="{{ route('admin.countries.destroy', $c) }}" onsubmit="return confirm('Delete {{ $c->name }}? Its job list will be removed too.')">
                            @csrf @method('DELETE')
                            <button class="inline-flex items-center gap-1.5 text-sm font-semibold text-red-600 hover:underline"><x-admin.icon name="trash" class="h-4 w-4" /> Delete</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-2xl bg-white p-8 text-center text-sm text-slate-500 sm:col-span-2 xl:col-span-3">No countries yet.</p>
        @endforelse
    </div>
@endsection
