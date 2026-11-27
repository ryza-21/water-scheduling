<?php

namespace App\Http\Controllers;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,community_user'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $result = $this->authService->authenticate(
            $validated['username'],
            $validated['password'],
            $validated['role']
        );

        if (!$result['success']) {
            return back()
                ->withErrors([
                    $result['field'] => $result['message'],
                ])
                ->withInput($request->only('username', 'role'));
        }

        Auth::login($result['user']);

        $request->session()->regenerate();

        if ($result['user']->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($result['user']->role === 'community_user') {
            return redirect()->route('user.dashboard');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'role' => 'Your account does not have a valid role.',
            ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}
