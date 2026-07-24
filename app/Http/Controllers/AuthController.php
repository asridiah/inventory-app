<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function googleRedirect(): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()
                ->route('login')
                ->with('oauth_error', 'Google OAuth belum dikonfigurasi di file .env.');
        }

        $state = Str::random(40);
        session(['google_oauth_state' => $state]);

        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => route('auth.google.callback'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function googleCallback(): RedirectResponse
    {
        if (request('state') !== session('google_oauth_state')) {
            return redirect()
                ->route('login')
                ->with('oauth_error', 'Sesi login Google tidak valid. Silakan coba lagi.');
        }

        if (! request('code')) {
            return redirect()
                ->route('login')
                ->with('oauth_error', 'Google tidak mengirim kode login.');
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => route('auth.google.callback'),
            'grant_type' => 'authorization_code',
            'code' => request('code'),
        ]);

        if (! $tokenResponse->successful()) {
            return redirect()
                ->route('login')
                ->with('oauth_error', 'Gagal mengambil token dari Google.');
        }

        $profileResponse = Http::withToken($tokenResponse->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v2/userinfo');

        if (! $profileResponse->successful()) {
            return redirect()
                ->route('login')
                ->with('oauth_error', 'Gagal mengambil profil Google.');
        }

        $profile = $profileResponse->json();

        $user = User::updateOrCreate(
            ['email' => $profile['email']],
            [
                'name' => $profile['name'] ?? $profile['email'],
                'google_id' => $profile['id'] ?? null,
                'avatar' => $profile['picture'] ?? null,
                'email_verified_at' => now(),
                'password' => bcrypt(Str::random(32)),
            ]
        );

        Auth::login($user, true);
        request()->session()->regenerate();
        session()->forget('google_oauth_state');

        return redirect()->route('inventory.index');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
