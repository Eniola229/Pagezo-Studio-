<?php

declare(strict_types=1);

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Notifications\Support\ContactReceivedNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('marketing.contact');
    }

    public function send(Request $request): RedirectResponse
    {
        // Honeypot: real people never fill the hidden "website" field. Pretend success to bots.
        if (filled($request->input('website'))) {
            return redirect()->route('contact')->with('status', __('Thanks. Your message has been sent.'));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $contact = ContactMessage::query()->create($data + ['ip' => $request->ip(), 'status' => 'new']);

        $to = setting('contact.email') ?: setting('site.support_email') ?: config('mail.from.address');
        try {
            if ($to) {
                Notification::route('mail', $to)->notify(new ContactReceivedNotification($contact));
            }
        } catch (\Throwable $e) {
            // The message is saved; a mail failure must not lose it or show the visitor an error.
            Log::warning('Contact notification failed: '.$e->getMessage());
        }

        return redirect()->route('contact')->with('status', __('Thanks. Your message has been sent. We reply within one working day.'));
    }
}
