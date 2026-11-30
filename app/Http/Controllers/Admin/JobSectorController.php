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

class JobSectorController extends Controller
{
    public function index(): View
    {
        return view('admin.job-sectors.index', [
            'sectors' => JobSector::with('countries:id,name')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new JobSector(['is_active' => true, 'icon' => 'Briefcase', 'sort_order' => (JobSector::max('sort_order') ?? 0) + 10]));
    }

    public function store(Request $request): RedirectResponse
    {
        $sector = JobSector::create($this->validated($request));
        $sector->countries()->sync($request->input('countries', []));

        return redirect()->route('admin.job-sectors.index')->with('success', "{$sector->name} added.");
    }

    public function edit(JobSector $jobSector): View
    {
        return $this->form($jobSector);
    }

    public function update(Request $request, JobSector $jobSector): RedirectResponse
    {
        $jobSector->update($this->validated($request, $jobSector));
        $jobSector->countries()->sync($request->input('countries', []));

        return redirect()->route('admin.job-sectors.index')->with('success', "{$jobSector->name} saved.");
    }

    public function destroy(JobSector $jobSector): RedirectResponse
    {
        $jobSector->delete();

        return redirect()->route('admin.job-sectors.index')->with('success', "{$jobSector->name} deleted.");
    }

    private function form(JobSector $sector): View
    {
        return view('admin.job-sectors.form', [
            'sector' => $sector,
            'icons' => Icons::ALLOWED,
            'countries' => Country::orderBy('sort_order')->orderBy('id')->get(),
            'selected' => $sector->exists ? $sector->countries()->pluck('countries.id')->all() : [],
        ]);
    }

    private function validated(Request $request, ?JobSector $sector = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:60', Rule::unique('job_sectors', 'slug')->ignore($sector?->id)],
            'icon' => ['required', Rule::in(Icons::ALLOWED)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65000'],
            'countries' => ['array'],
            'countries.*' => ['integer', 'exists:countries,id'],
        ]);

        unset($data['countries']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
