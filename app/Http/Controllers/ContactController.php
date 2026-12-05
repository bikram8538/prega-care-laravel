<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $recipient = config('motherhood.contact_email');

        if (!$recipient) {
            Log::info('Website enquiry received; set MOTHERHOOD_CONTACT_EMAIL to receive enquiries.', $data);
            return back()->with('status', 'Thank you! Your enquiry has been received. Please also use the WhatsApp or email contact shown on this page to reach the team directly.');
        }

        try {
            Mail::raw(
                "New website enquiry\n\nName: {$data['name']}\nEmail: {$data['email']}\nPhone: ".($data['phone'] ?? 'Not provided')."\n\nMessage:\n{$data['message']}",
                function ($mail) use ($recipient, $data) {
                    $mail->to($recipient)
                        ->replyTo($data['email'], $data['name'])
                        ->subject('New motherhood course enquiry');
                }
            );
        } catch (\Throwable $e) {
            Log::error('Could not send website enquiry: '.$e->getMessage());
            return back()->withInput()->with('error', 'Your message could not be emailed just now. Please contact us using the details on this page.');
        }

        return back()->with('status', 'Thank you! Your message has been sent. We will get back to you soon.');
    }
}
