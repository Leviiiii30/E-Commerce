<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;

class EmailVerificationController extends Controller
{
    public function notice()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if ($user->hasVerifiedEmail()) {
            $route = $user->role === 'admin' ? 'dashboard-admin' : 'dashboard-buyer';
            return redirect()->route($route)->with('success', 'Email Anda sudah terverifikasi.');
        }

        return view('content.authentications.verify-email');
    }

    public function verify(EmailVerificationRequest $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            $route = $request->user()->role === 'admin' ? 'dashboard-admin' : 'dashboard-buyer';
            return redirect()->route($route)->with('success', 'Email sudah diverifikasi.');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        $route = $request->user()->role === 'admin' ? 'dashboard-admin' : 'dashboard-buyer';
        return redirect()->route($route)->with('success', 'Email berhasil diverifikasi.');
    }

    public function resend(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if ($user->hasVerifiedEmail()) {
            $route = $user->role === 'admin' ? 'dashboard-admin' : 'dashboard-buyer';
            return redirect()->route($route)->with('success', 'Email sudah terverifikasi.');
        }

        try {
            $user->sendEmailVerificationNotification();
            return back()->with('success', 'Link verifikasi baru telah dikirim ke email Anda.');
        } catch (\Exception $e) {
            Log::error('Failed to resend verification email: '.$e->getMessage(), ['user_id' => $user->id]);
            $verificationLink = URL::temporarySignedRoute(
                'verification.verify',
                Carbon::now()->addMinutes(60),
                ['id' => $user->id, 'hash' => sha1($user->email)]
            );
            return back()->with('error', 'Gagal mengirim email verifikasi. Silakan periksa konfigurasi SMTP atau gunakan App Password Gmail.')
                ->with('verification_link', $verificationLink);
        }
    }

    public function manualVerify(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            $route = $user->role === 'admin' ? 'dashboard-admin' : 'dashboard-buyer';
            return redirect()->route($route)->with('success', 'Email sudah terverifikasi.');
        }

        $user->markEmailAsVerified();
        event(new Verified($user));

        $route = $user->role === 'admin' ? 'dashboard-admin' : 'dashboard-buyer';
        return redirect()->route($route)->with('success', 'Email berhasil diverifikasi secara manual.');
    }
}
