<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function authenticate(string $username, string $password, string $role): array
    {
        $user = User::where('email', $username)
            ->orWhere('name', $username)
            ->first();

        if (!$user) {
            return [
                'success' => false,
                'field' => 'username',
                'message' => 'Account not found. Check your username or email.',
            ];
        }

        if (!Hash::check($password, $user->password)) {
            return [
                'success' => false,
                'field' => 'password',
                'message' => 'Incorrect password.',
            ];
        }

        if ($user->role !== $role) {
            return [
                'success' => false,
                'field' => 'role',
                'message' => 'The selected account type does not match your account.',
            ];
        }

        return [
            'success' => true,
            'user' => $user,
        ];
    }
}
