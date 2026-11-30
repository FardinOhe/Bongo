@extends('admin.layout')
@section('title', $country->exists ? 'Edit '.$country->name : 'Add country')

@section('content')
    <a href="{{ route('admin.countries.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-royal hover:underline">
        <x-admin.icon name="arrow-left" class="h-4 w-4" /> All countries
    </a>

    <form method="POST" action="{{ $country->exists ? route('admin.countries.update', $country) : route('admin.countries.store') }}" class="grid gap-6 lg:grid-cols-3">
        @csrf
        @if ($country->exists) @method('PUT') @endif

        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-4 text-lg font-bold text-navy">Basic details</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.input label="Country name" name="name" :value="$country->name" required />
                    <div>
                        <label for="f_flag_code" class="mb-1.5 block text-sm font-semibold text-navy">Flag <span class="text-red-500">*</span></label>
                        <select id="f_flag_code" name="flag_code" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm">
                            @foreach ($flags as $code => $label)<option value="{{ $code }}" @selected(old('flag_code', $country->flag_code) === $code)>{{ $label }} ({{ $code }})</option>@endforeach
                        </select>
                        @error('flag_code')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <x-admin.textarea class="sm:col-span-2" label="Short description" name="blurb" :value="$country->blurb" rows="2" required />
                </div>
            </section>

            <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-4 text-lg font-bold text-navy">Key information</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.input label="Capital" name="capital" :value="$country->capital" required />
                    <x-admin.input label="Currency" name="currency" :value="$country->currency" required help="e.g. Polish złoty (PLN)" />
                    <x-admin.input label="Language" name="language" :value="$country->language" required />
                    <x-admin.input label="EU / Schengen" name="bloc" :value="$country->bloc" required help="e.g. EU & Schengen member" />
                    <x-admin.input class="sm:col-span-2" label="Usual visa route" name="visa_route" :value="$country->visa_route" required />
                </div>
            </section>

            <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-1 text-lg font-bold text-navy">Photos</h2>
                <p class="mb-4 text-xs text-slate-500">Use an Unsplash photo id (starts with <code>photo-</code>, from the photo’s URL) or a full image URL.</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.input label="Card photo" name="image" :value="$country->image" required />
                    <x-admin.input label="Card photo description (alt text)" name="image_alt" :value="$country->image_alt" required />
                    <x-admin.input label="Slideshow city name" name="hero_city" :value="$country->hero_city" help="Shown in the top slideshow. Leave photo empty to hide." />
                    <x-admin.input label="Slideshow photo" name="hero_image" :value="$country->hero_image" />
                    <x-admin.input class="sm:col-span-2" label="Slideshow photo description" name="hero_image_alt" :value="$country->hero_image_alt" />
                </div>
                @foreach (['image' => 'Card', 'hero_image' => 'Slideshow'] as $field => $label)
                    @php($v = old($field, $country->$field))
                    @if ($v)
                        @php($src = str_starts_with($v, 'photo-') ? 'https://images.unsplash.com/'.$v.'?auto=format&fit=crop&w=600&h=300&q=60' : $v)
                        <figure class="mt-4 inline-block w-full sm:w-[48%] sm:pr-3">
                            <img src="{{ $src }}" alt="" class="h-32 w-full rounded-xl bg-slate-200 object-cover">
                            <figcaption class="mt-1 text-xs text-slate-500">{{ $label }} preview</figcaption>
                        </figure>
                    @endif
                @endforeach
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-1 text-lg font-bold text-navy">Job sectors</h2>
                <p class="mb-4 text-xs text-slate-500">Tick the jobs available in this country.</p>
                @php($checked = collect(old('job_sectors', $selected))->map(fn ($v) => (int) $v)->all())
                <div class="space-y-2">
                    @forelse ($sectors as $s)
                        <label class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2 text-sm hover:bg-slate-50">
                            <input type="checkbox" name="job_sectors[]" value="{{ $s->id }}" @checked(in_array($s->id, $checked, true)) class="h-4 w-4 accent-navy">
                            <span class="font-medium text-navy">{{ $s->name }}</span>
                            @unless ($s->is_active)<span class="ml-auto text-xs text-slate-400">hidden</span>@endunless
                        </label>
                    @empty
                        <p class="text-sm text-slate-500">No job sectors yet. <a class="font-semibold text-royal" href="{{ route('admin.job-sectors.create') }}">Add one</a>.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-4 text-lg font-bold text-navy">Settings</h2>
                <x-admin.input label="Display order" name="sort_order" type="number" min="0" :value="$country->sort_order" required help="Lower numbers appear first." />
                <x-admin.input class="mt-4" label="URL key (slug)" name="slug" :value="$country->slug" help="Leave empty to create it from the name." />
                <label class="mt-4 flex items-center gap-3 text-sm font-semibold text-navy">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $country->is_active)) class="h-5 w-5 accent-navy"> Show on website
                </label>
                <button class="mt-6 w-full rounded-full bg-gradient-to-r from-[#F4A900] via-[#FFC233] to-[#E39A00] py-3 font-bold text-navy shadow hover:-translate-y-0.5">
                    {{ $country->exists ? 'Save changes' : 'Add country' }}
                </button>
            </section>
        </aside>
    </form>
@endsection
