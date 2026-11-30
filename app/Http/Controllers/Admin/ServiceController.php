<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\Icons;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Service(['is_active' => true, 'icon' => 'Briefcase', 'details' => [], 'sort_order' => (Service::max('sort_order') ?? 0) + 10]));
    }

    public function store(Request $request): RedirectResponse
    {
        $service = Service::create($this->validated($request));

        return redirect()->route('admin.services.index')->with('success', "{$service->title} added.");
    }

    public function edit(Service $service): View
    {
        return $this->form($service);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request, $service));

        return redirect()->route('admin.services.index')->with('success', "{$service->title} saved.");
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', "{$service->title} deleted.");
    }

    private function form(Service $service): View
    {
        return view('admin.services.form', ['service' => $service, 'icons' => Icons::ALLOWED]);
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('title'))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:60', Rule::unique('services', 'slug')->ignore($service?->id)],
            'summary' => ['required', 'string', 'max:255'],
            'icon' => ['required', Rule::in(Icons::ALLOWED)],
            'details_text' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65000'],
        ]);

        // One bullet point per line
        $data['details'] = collect(preg_split('/\r\n|\r|\n/', (string) ($data['details_text'] ?? '')))
            ->map(fn ($line) => trim($line))->filter()->values()->all();
        unset($data['details_text']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
