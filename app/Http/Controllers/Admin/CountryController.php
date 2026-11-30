<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\JobSector;
use App\Support\Icons;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(): View
    {
        return view('admin.countries.index', [
            'countries' => Country::withCount('jobSectors')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Country(['is_active' => true, 'sort_order' => (Country::max('sort_order') ?? 0) + 10]));
    }

    public function store(Request $request): RedirectResponse
    {
        $country = Country::create($this->validated($request));
        $country->jobSectors()->sync($request->input('job_sectors', []));

        return redirect()->route('admin.countries.index')->with('success', "{$country->name} added.");
    }

    public function edit(Country $country): View
    {
        return $this->form($country);
    }

    public function update(Request $request, Country $country): RedirectResponse
    {
        $country->update($this->validated($request, $country));
        $country->jobSectors()->sync($request->input('job_sectors', []));

        return redirect()->route('admin.countries.index')->with('success', "{$country->name} saved.");
    }

    public function destroy(Country $country): RedirectResponse
    {
        $country->delete();

        return redirect()->route('admin.countries.index')->with('success', "{$country->name} deleted.");
    }

    private function form(Country $country): View
    {
        return view('admin.countries.form', [
            'country' => $country,
            'sectors' => JobSector::orderBy('sort_order')->orderBy('id')->get(),
            'selected' => $country->exists ? $country->jobSectors()->pluck('job_sectors.id')->all() : [],
            'flags' => Icons::FLAGS,
        ]);
    }

    private function validated(Request $request, ?Country $country = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:60', Rule::unique('countries', 'slug')->ignore($country?->id)],
            'flag_code' => ['required', 'string', 'max:5'],
            'image' => ['required', 'string', 'max:255'],
            'image_alt' => ['required', 'string', 'max:255'],
            'blurb' => ['required', 'string', 'max:500'],
            'capital' => ['required', 'string', 'max:80'],
            'currency' => ['required', 'string', 'max:80'],
            'language' => ['required', 'string', 'max:80'],
            'bloc' => ['required', 'string', 'max:120'],
            'visa_route' => ['required', 'string', 'max:200'],
            'hero_city' => ['nullable', 'string', 'max:80'],
            'hero_image' => ['nullable', 'string', 'max:255'],
            'hero_image_alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65000'],
            'job_sectors' => ['array'],
            'job_sectors.*' => ['integer', 'exists:job_sectors,id'],
        ]);

        unset($data['job_sectors']);
        $data['is_active'] = $request->boolean('is_active');
        $data['flag_code'] = strtolower($data['flag_code']);

        return $data;
    }
}
