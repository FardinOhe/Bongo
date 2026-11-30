@extends('admin.layout')
@section('title', $service->exists ? 'Edit '.$service->title : 'Add service')

@section('content')
    <a href="{{ route('admin.services.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-royal hover:underline">
        <x-admin.icon name="arrow-left" class="h-4 w-4" /> All services
    </a>

    <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="grid gap-6 lg:grid-cols-3">
        @csrf
        @if ($service->exists) @method('PUT') @endif

        <section class="space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <x-admin.input label="Service title" name="title" :value="$service->title" required />
            <x-admin.input label="Short summary" name="summary" :value="$service->summary" required help="Shown on the service card." />
            <x-admin.textarea label="What we help with" name="details_text" :value="implode(PHP_EOL, (array) $service->details)" rows="6" help="One bullet point per line. Shown when a visitor opens the service." />
            <div>
                <label for="f_icon" class="mb-1.5 block text-sm font-semibold text-navy">Icon <span class="text-red-500">*</span></label>
                <select id="f_icon" name="icon" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm">
                    @foreach ($icons as $icon)<option value="{{ $icon }}" @selected(old('icon', $service->icon) === $icon)>{{ $icon }}</option>@endforeach
                </select>
                @error('icon')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
            </div>
        </section>

        <aside class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-4 text-lg font-bold text-navy">Settings</h2>
            <x-admin.input label="Display order" name="sort_order" type="number" min="0" :value="$service->sort_order" required help="Lower numbers appear first." />
            <x-admin.input class="mt-4" label="URL key (slug)" name="slug" :value="$service->slug" help="Leave empty to create it from the title." />
            <label class="mt-4 flex items-center gap-3 text-sm font-semibold text-navy">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active)) class="h-5 w-5 accent-navy"> Show on website
            </label>
            <button class="mt-6 w-full rounded-full bg-gradient-to-r from-[#F4A900] via-[#FFC233] to-[#E39A00] py-3 font-bold text-navy shadow hover:-translate-y-0.5">
                {{ $service->exists ? 'Save changes' : 'Add service' }}
            </button>
        </aside>
    </form>
@endsection
