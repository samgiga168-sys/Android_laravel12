<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Jetstream\Jetstream;

class SocialiteController extends Controller
{
    // Domain atau route yang valid untuk redirect
    protected $allowedRedirects = [
        '/admin',
        '/dashboard',
        '/', // fallback
    ];

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')
                ->stateless()
                ->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name'               => $googleUser->getName(),
                    'email'              => $googleUser->getEmail(),
                    'profile_photo_path' => $googleUser->getAvatar(),
                ]);
            } else {
                // Update nama dan foto profil setiap login
                $user->update([
                    'name'               => $googleUser->getName(),
                    'profile_photo_path' => $googleUser->getAvatar(),
                ]);
            }

            if ($user instanceof MustVerifyEmail && !$user->hasVerifiedEmail()) {
                $user->markEmailAsVerified();
            }

            // Auth::login($user);

            Auth::login($user, true);
            // Gunakan login Jetstream (dengan session regenerate)
            $request->session()->regenerate();

            // Tentukan redirect aman berdasarkan usertype
            $redirectPath = '/'; // fallback
            if ($user->usertype === 'admin') {
                $redirectPath = '/admin';
            } elseif ($user->usertype === 'user') {
                $redirectPath = '/dashboard';
            }

            // Cek apakah redirect termasuk allowed
            if (!in_array($redirectPath, $this->allowedRedirects)) {
                $redirectPath = '/';
            }

            return redirect($redirectPath);

        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['msg' => 'Gagal login dengan Google: ' . $e->getMessage()]);
        }
    }
}
