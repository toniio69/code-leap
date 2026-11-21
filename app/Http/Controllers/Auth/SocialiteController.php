<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Spatie\Permission\Models\Role;
use Throwable;

class SocialiteController extends Controller
{
    /** @var list<string> */
    protected array $supportedProviders = ['google'];

    public function redirect(string $provider): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        if (! in_array($provider, $this->supportedProviders, true)) {
            return redirect()->route('login')->with('error', 'Social login with '.$provider.' is not supported yet.');
        }

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        if (! in_array($provider, $this->supportedProviders, true)) {
            return redirect()->route('login')->with('error', 'Social login with '.$provider.' is not supported yet.');
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (InvalidStateException $e) {
            return redirect()->route('login')->with('error', 'Social login session expired. Please try again.');
        } catch (Throwable $e) {
            Log::error('Social login failed', [
                'provider' => $provider,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('login')->with('error', 'Unable to complete social login. Please try again.');
        }

        $email = $socialUser->getEmail();

        if (! $email) {
            return redirect()->route('login')->with('error', 'Your Google account did not share an email address. Please try another sign-in method.');
        }

        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            $user = $existingUser;
        } else {
            $user = User::create([
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? explode('@', $email)[0],
                'email' => $email,
                'password' => bcrypt(Str::random(24)),
                'role' => 'student',
                'email_verified_at' => now(),
            ]);

            $studentRole = Role::where('name', 'student')->where('guard_name', 'web')->first();
            if ($studentRole) {
                $user->assignRole($studentRole->name);
            }
        }

        Auth::login($user);

        request()->session()->regenerate();

        return redirect()->intended('/dashboard');
    }
}