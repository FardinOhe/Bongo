<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Enquiry;
use App\Models\JobSector;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $byStatus = Enquiry::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.dashboard', [
            'stats' => [
                'enquiries' => Enquiry::count(),
                'new' => (int) ($byStatus['new'] ?? 0),
                'today' => Enquiry::whereDate('created_at', today())->count(),
                'countries' => Country::where('is_active', true)->count(),
                'jobSectors' => JobSector::where('is_active', true)->count(),
                'services' => Service::where('is_active', true)->count(),
            ],
            'byStatus' => $byStatus,
            'latest' => Enquiry::latest()->limit(8)->get(),
            'topDestinations' => Enquiry::query()
                ->selectRaw('destination, COUNT(*) as total')
                ->groupBy('destination')->orderByDesc('total')->limit(5)->get(),
        ]);
    }
}
