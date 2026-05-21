<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showResetRequestForm()
    {
        return view('content.authentications.auth-forgot-password-basic');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Exception $exception) {
            Log::error('Failed to send password reset email: '.$exception->getMessage(), ['email' => $request->email]);

            $user = User::where('email', $request->email)->first();
            if ($user) {
                $token = Password::broker()->createToken($user);
                $resetUrl = url(route('password.reset', ['token' => $token, 'email' => $request->email], false));

                return back()
                    ->with('success', 'Reset link tidak dapat dikirim lewat email saat ini. Silakan gunakan tautan langsung di bawah untuk mereset kata sandi Anda.')
                    ->with('reset_link', $resetUrl);
            }

            return back()->with('error', 'Gagal mengirim tautan reset. Silakan periksa konfigurasi SMTP atau coba lagi nanti.');
        }

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('content.authentications.auth-reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru Anda.')
            : back()->withErrors(['email' => __($status)]);
    }
}
