<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('pages.login', ['hal' => 'Login']);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('username', $credentials['username'])->first();
        $passwordValid = false;

        if ($user) {
            if (Hash::check($credentials['password'], $user->password)) {
                $passwordValid = true;
            } elseif (
                strlen($user->password) === 32
                && ctype_xdigit($user->password)
                && hash_equals($user->password, md5($credentials['password']))
            ) {
                $passwordValid = true;
            }
        }

        if (! $passwordValid || ! $user) {
            return back()
                ->withInput($request->only('username'))
                ->with('pesan_error', 'Invalid username or password.');
        }

        if (! Hash::check($credentials['password'], $user->password) || Hash::needsRehash($user->password)) {
            $user->password = Hash::make($credentials['password']);
            $user->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
