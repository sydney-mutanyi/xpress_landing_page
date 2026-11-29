<?php

namespace App\Http\Controllers;

use App\Mail\DemoRequestReceived;
use App\Models\DemoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class DemoRequestController extends Controller
{
    /**
     * Store a demo or quotation enquiry submitted from the marketing site.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:160'],
            'email' => ['required', 'string', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subscribers' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:2000'],
            'source' => ['nullable', 'string', 'max:60'],
            // Honeypot: real browsers leave this field empty.
            'website' => ['nullable', 'string', 'max:0'],
        ], [
            'website.max' => 'This submission could not be verified. Please try again.',
        ]);

        unset($validated['website']);

        $demoRequest = DemoRequest::create([
            'name' => $validated['name'],
            'company' => $validated['company'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subscribers' => $validated['subscribers'] ?? null,
            'message' => $validated['message'] ?? null,
            'source' => $validated['source'] ?? 'website',
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        $recipient = config('site.sales_email');

        if (filled($recipient)) {
            try {
                Mail::to($recipient)->send(new DemoRequestReceived($demoRequest));
            } catch (Throwable $exception) {
                Log::warning('Demo request notification could not be sent.', [
                    'demo_request_id' => $demoRequest->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()
            ->to(route('home').'#request-demo')
            ->with('demo_status', 'Thanks, '.$validated['name'].'. Your request has reached our team — we will be in touch shortly.');
    }
}
