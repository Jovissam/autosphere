<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $admin = User::query()
            ->where('is_admin', true)
            ->where(function ($query) use ($credentials): void {
                $query
                    ->where('email', $credentials['login'])
                    ->orWhere('username', $credentials['login']);
            })
            ->first();

        if (
            ! $admin ||
            ! Hash::check($credentials['password'], $admin->password)
        ) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors([
                    'login' => 'The provided admin credentials are invalid.',
                ]);
        }

        $request->session()->regenerate();
        $request->session()->put('admin_user_id', $admin->id);
        $request->session()->put('is_admin', true);

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Welcome back.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget(['is_admin', 'admin_user_id']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been signed out.');
    }
}
