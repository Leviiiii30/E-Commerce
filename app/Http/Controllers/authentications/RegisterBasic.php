<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;

class RegisterBasic extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-register-basic');
  }

  public function store(Request $request)
  {
    $data = $request->validate([
      'name' => ['required','string','max:255'],
      'email' => ['required','email','max:255','unique:users,email'],
      'phone' => ['nullable','string','max:30'],
      'password' => ['required','string','min:8','confirmed'],
      'terms' => ['accepted'],
      'admin_code' => ['nullable','string'],
    ]);

    $adminCode = env('ADMIN_REGISTER_CODE', 'ADMIN123');
    $role = 'buyer';

    if (!empty($data['admin_code'])) {
      if ($data['admin_code'] !== $adminCode) {
        return back()->withInput()->withErrors(['admin_code' => 'Kode admin tidak valid.']);
      }
      $role = 'admin';
    }

    $user = User::create([
      'name' => $data['name'],
      'email' => $data['email'],
      'password' => Hash::make($data['password']),
      'phone' => $data['phone'] ?? null,
      'role' => $role,
    ]);

    try {
        $user->sendEmailVerificationNotification();
        $message = 'Akun berhasil dibuat. Silakan cek email untuk verifikasi.';
        $redirect = redirect('/')->with('success', $message);
    } catch (\Exception $e) {
        Log::error('Failed to send verification email during registration: '.$e->getMessage(), ['user_id' => $user->id]);
        $message = 'Akun berhasil dibuat. Namun email verifikasi gagal dikirim. Silakan periksa konfigurasi email.';
        $verificationLink = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );
        $redirect = redirect()->route('verification.notice')
            ->with('error', $message)
            ->with('verification_link', $verificationLink);
    }

    Auth::login($user);
    return $redirect;
  }
}
