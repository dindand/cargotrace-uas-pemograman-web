<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\ExternalApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected ExternalApiService $apiService;

    public function __construct(ExternalApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Live Port Weather (Singapore Hub: 1.2644, 103.8400)
        $weather = $this->apiService->getWeather(1.2644, 103.8400);

        // Live Exchange Rates
        $currency = $this->apiService->getExchangeRates('USD');

        return view('auth.login', [
            'weather'  => $weather,
            'currency' => $currency,
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            AuditLog::create([
                'user_id'    => $user->id,
                'action'     => 'USER_LOGIN',
                'entity_type'=> User::class,
                'entity_id'  => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success'  => true,
                    'user'     => $user,
                    'redirect' => route('dashboard'),
                ]);
            }

            return redirect()->intended(route('dashboard'));
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'The provided credentials do not match our records.',
            ], 422);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function quickLogin(Request $request, string $role)
    {
        $email = match ($role) {
            'admin'    => 'admin@cargotrace.com',
            'staff'    => 'staff@cargotrace.com',
            'customer' => 'customer@cargotrace.com',
            default    => 'customer@cargotrace.com',
        };

        $user = User::where('email', $email)->first();
        if ($user) {
            Auth::login($user);
            $request->session()->regenerate();

            AuditLog::create([
                'user_id'    => $user->id,
                'action'     => 'QUICK_LOGIN_DEMO',
                'entity_type'=> User::class,
                'entity_id'  => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()->route('dashboard');
        }

        return redirect()->route('login');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            AuditLog::create([
                'user_id'    => Auth::id(),
                'action'     => 'USER_LOGOUT',
                'entity_type'=> User::class,
                'entity_id'  => Auth::id(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
