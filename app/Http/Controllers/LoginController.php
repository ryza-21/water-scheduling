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
            'role' => 'required|in:admin,community_user',
            'username' => 'required|string',
            'password' => 'required|string',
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

        return redirect()->route('user.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
