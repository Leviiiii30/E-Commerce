<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('content.pages.contact');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        try {
            Mail::to('ahmadaliramlan30@gmail.com')->send(new ContactMessage($validated));
        } catch (\Exception $e) {
            Log::error('Contact form mail failed: ' . $e->getMessage(), [
                'contact' => $validated,
            ]);

            return redirect()->route('contact')
                ->with('error', 'Pesan tidak dapat dikirim sekarang. Silakan coba lagi dalam beberapa menit.');
        }

        return redirect()->route('contact')->with('success', 'Pesan Anda telah dikirim. Tim kami akan segera merespons.');
    }
}
