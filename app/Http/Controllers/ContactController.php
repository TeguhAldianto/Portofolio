<?php

namespace App\Http\Controllers;

use App\Actions\SendContactMessage;
use App\Http\Requests\ContactRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    public function send(ContactRequest $request, SendContactMessage $sendContactMessage)
    {
        // Honeypot: bot terdeteksi, pura-pura sukses tanpa mengirim email
        if ($request->isSpam()) {
            return back()->with('success', 'Pesan berhasil dikirim! Saya akan menghubungi Anda segera.');
        }

        // ponytail: prevent spam, 1 request/min per IP
        $throttleKey = 'contact_'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 1)) {
            return back()->withInput()->with('error', 'Terlalu banyak percobaan. Coba lagi dalam satu menit.');
        }
        RateLimiter::hit($throttleKey, 60);

        try {
            $sendContactMessage->handle($request->validated());

            return back()->with('success', 'Pesan berhasil dikirim! Saya akan menghubungi Anda segera.');
        } catch (\Throwable $e) {
            Log::error('Contact mail error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Gagal mengirim pesan. Silakan coba beberapa saat lagi.');
        }
    }
}
