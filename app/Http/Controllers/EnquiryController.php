<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EnquiryController extends Controller
{
    /**
     * Store an enquiry submitted from the website contact form.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'min:2', 'max:120'],
            'email'       => ['required', 'email', 'max:190'],
            'phone'       => ['required', 'string', 'regex:/^\+?[0-9\s-]{8,16}$/'],
            'destination' => ['required', 'string', 'max:80'],
            'job'         => ['nullable', 'string', 'max:80'],
            'service'     => ['required', 'string', 'max:80'],
            'message'     => ['required', 'string', 'min:10', 'max:3000'],
            'consent'     => ['accepted'],
        ], [
            'phone.regex'      => 'Please enter a valid phone number (e.g. +8801XXXXXXXXX).',
            'consent.accepted' => 'Please confirm we may contact you.',
        ]);

        unset($data['consent']);

        $enquiry = Enquiry::create($data + [
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        Log::info('New website enquiry', ['id' => $enquiry->id, 'destination' => $enquiry->destination]);

        return response()->json([
            'message' => 'Thank you! Your enquiry has been received. A counsellor will contact you soon.',
        ], 201);
    }
}
