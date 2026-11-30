@extends('admin.layout')
@section('title', $sector->exists ? 'Edit '.$sector->name : 'Add job sector')

@section('content')
    <a href="{{ route('admin.job-sectors.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-royal hover:underline">
        <x-admin.icon name="arrow-left" class="h-4 w-4" /> All job sectors
    </a>

    <form method="POST" action="{{ $sector->exists ? route('admin.job-sectors.update', $sector) : route('admin.job-sectors.store') }}" class="grid gap-6 lg:grid-cols-3">
        @csrf
        @if ($sector->exists) @method('PUT') @endif

        <section class="space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <x-admin.input label="Job sector name" name="name" :value="$sector->name" required help="e.g. Welding, Warehouse, Construction" />
            <div>
                <label for="f_icon" class="mb-1.5 block text-sm font-semibold text-navy">Icon <span class="text-red-500">*</span></label>
                <select id="f_icon" name="icon" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm">
                    @foreach ($icons as $icon)<option value="{{ $icon }}" @selected(old('icon', $sector->icon) === $icon)>{{ $icon }}</option>@endforeach
                </select>
                <p class="mt-1 text-xs text-slate-500">Preview icons at <a href="https://lucide.dev/icons" target="_blank" rel="noopener" class="text-royal underline">lucide.dev/icons</a>.</p>
                @error('icon')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <p class="mb-2 text-sm font-semibold text-navy">Available in</p>
                @php($checked = collect(old('countries', $selected))->map(fn ($v) => (int) $v)->all())
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($countries as $c)
                        <label class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2 text-sm hover:bg-slate-50">
                            <input type="checkbox" name="countries[]" value="{{ $c->id }}" @checked(in_array($c->id, $checked, true)) class="h-4 w-4 accent-navy">
                            <span class="font-medium text-navy">{{ $c->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </section>

        <aside class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-4 text-lg font-bold text-navy">Settings</h2>
            <x-admin.input label="Display order" name="sort_order" type="number" min="0" :value="$sector->sort_order" required help="Lower numbers appear first." />
            <x-admin.input class="mt-4" label="URL key (slug)" name="slug" :value="$sector->slug" help="Leave empty to create it from the name." />
            <label class="mt-4 flex items-center gap-3 text-sm font-semibold text-navy">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $sector->is_active)) class="h-5 w-5 accent-navy"> Show on website
            </label>
            <button class="mt-6 w-full rounded-full bg-gradient-to-r from-[#F4A900] via-[#FFC233] to-[#E39A00] py-3 font-bold text-navy shadow hover:-translate-y-0.5">
                {{ $sector->exists ? 'Save changes' : 'Add job sector' }}
            </button>
        </aside>
    </form>
@endsection
