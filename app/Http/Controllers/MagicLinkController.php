<?php

namespace App\Http\Controllers;

use App\Models\MagicLoginToken;
use App\Models\User;
use App\Notifications\MagicLinkNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MagicLinkController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.magic-link');
    }

    public function sendMagicLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $user = User::query()->where('email', $request->email)->first();

        if ($user) {
            $token = MagicLoginToken::generateToken($user->email);

            $user->notify(new MagicLinkNotification($token));

            // For testing: Display the magic link directly
            $magicLink = route('magic-link.verify', ['token' => $token->token]);

            return back()
                ->with('magic_link', $magicLink)
                ->with('status', 'We have sent you a login link! Please check your email.');
        }

        return back()->withErrors(['email' => 'User not found.']);
    }

    public function verifyMagicLink(Request $request, string $token): RedirectResponse
    {
        $magicToken = MagicLoginToken::query()
            ->where('token', $token)
            ->first();

        if (! $magicToken || ! $magicToken->isValid()) {
            return redirect()->route('login')
                ->with('error', 'This login link has expired or is invalid.');
        }

        $user = User::query()->where('email', $magicToken->email)->first();

        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'User not found.');
        }

        $magicToken->markAsUsed();

        Auth::login($user, remember: true);

        $request->session()->regenerate();

        return redirect()->intended('/admin');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
