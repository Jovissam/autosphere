<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:140'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        Mail::to((string) config('contact.sales_email'))
            ->send(new ContactInquiry($validated));

        return back()->with('success', 'Your message has been sent. Our team will get back to you shortly.');
    }
}
