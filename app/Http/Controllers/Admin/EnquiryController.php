<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $enquiries = $this->filtered($request)->latest()->paginate(20)->withQueryString();

        return view('admin.enquiries.index', [
            'enquiries' => $enquiries,
            'statuses' => Enquiry::STATUSES,
            'destinations' => Enquiry::query()->distinct()->orderBy('destination')->pluck('destination'),
            'filters' => $request->only(['q', 'status', 'destination']),
        ]);
    }

    public function show(Enquiry $enquiry): View
    {
        return view('admin.enquiries.show', ['enquiry' => $enquiry, 'statuses' => Enquiry::STATUSES]);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $enquiry->update($data);

        return redirect()->route('admin.enquiries.show', $enquiry)->with('success', 'Enquiry updated.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted.');
    }

    /** Download the (filtered) enquiries as a CSV file that opens in Excel. */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request)->latest();

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Bangla / special characters correctly
            fputcsv($out, ['ID', 'Date', 'Name', 'Email', 'Phone', 'Destination', 'Job', 'Service', 'Message', 'Status', 'Admin notes']);

            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $e) {
                    fputcsv($out, [
                        $e->id, $e->created_at?->format('Y-m-d H:i'), $e->name, $e->email, $e->phone,
                        $e->destination, $e->job, $e->service, $e->message, $e->statusLabel(), $e->admin_notes,
                    ]);
                }
            });

            fclose($out);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtered(Request $request): Builder
    {
        return Enquiry::query()
            ->when($request->filled('status'), fn (Builder $q) => $q->where('status', $request->string('status')))
            ->when($request->filled('destination'), fn (Builder $q) => $q->where('destination', $request->string('destination')))
            ->when($request->filled('q'), function (Builder $q) use ($request) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], (string) $request->string('q')).'%';
                $q->where(fn (Builder $w) => $w
                    ->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('job', 'like', $term)
                    ->orWhere('message', 'like', $term));
            });
    }
}
