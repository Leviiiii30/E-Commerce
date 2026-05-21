<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginBasic extends Controller
{
  public function index()
  {
    if (Auth::check()) {
      $user = Auth::user();
      if ($user->role === 'admin') {
        return redirect()->route('dashboard-admin');
      }

      return redirect()->route('dashboard-buyer');
    }

    return view('content.authentications.auth-login-basic');
  }

  public function authenticate(Request $request)
  {
    $credentials = $request->validate([
      'email' => ['required','email'],
      'password' => ['required'],
    ]);

    $remember = $request->boolean('remember');

    if (Auth::attempt($credentials, $remember)) {
          $request->session()->regenerate();
          $user = Auth::user();

            if ($user->role === 'admin') {
              return redirect()->route('dashboard-admin')->with('success', 'Berhasil login! Selamat datang kembali.');
            }

            return redirect()->route('dashboard-buyer')->with('success', 'Berhasil login! Selamat datang kembali.');
          }

          return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
          ])->onlyInput('email');

        }

        public function logout(Request $request)
  {
      Auth::logout();
      $request->session()->invalidate();
      $request->session()->regenerateToken();

      return redirect()->route('login')->with('success', 'Anda telah logout. Sampai jumpa kembali!');
  }
}
