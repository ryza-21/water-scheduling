<?php

namespace App\Http\Controllers;
use App\Services\RegistrationService;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    protected RegistrationService $registrationService;

    public function __construct(RegistrationService $registrationService)
    {
        $this->registrationService = $registrationService;
    }

    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $this->registrationService->register($validated);

        return redirect()->route('login')
            ->with('success', 'Registration successful! You can now log in.');
    }
}
