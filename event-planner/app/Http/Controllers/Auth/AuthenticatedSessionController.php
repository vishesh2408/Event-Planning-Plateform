<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
{
    // Authenticate the user
    $request->authenticate();

    // Regenerate the session to prevent session fixation
    $request->session()->regenerate();

    // Redirect based on user role after successful login
    $role = auth()->user()->role ?? null;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'vendor') {
        return redirect()->route('vendor.dashboard');
    }

    if ($role === 'guest') {
        return redirect()->route('guest.dashboard');
    }

    return redirect()->route('dashboard');
}


    /**
     * Handle an incoming authentication request.
     */
    // public function store(LoginRequest $request): RedirectResponse
    // {
       


    //     $request->authenticate();

    //     $request->session()->regenerate();
    
    //    // return redirect()->intended(); // ⚡ No need to give dashboard or anything here!
    //    return $this->authenticated($request, auth()->user());
    // }

  


    /**
     * After user is authenticated, redirect based on role
     */
    // protected function authenticated(Request $request, $user): RedirectResponse
    // {
    //     if ($user->role === 'admin') {
    //         return redirect()->route('admin.dashboard');
    //     }

    //     return redirect()->route('dashboard');
    // }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

}
