<?php

namespace App\Services;
use App\Models\ManagedUser;

class ManagedUserService
{
    // Retrieve all managed users
    public function getAll()
    {
        return ManagedUser::latest()->get();
    }

    // Calculate user statistics
    public function getUserStatistics()
    {
        $users = $this->getAll();

        return [
            'users' => $users,
            'totalUsers' => $users->count(),
            'activeUsers' => $users->where('status', 'Active')->count(),
            'inactiveUsers' => $users->where('status', 'Inactive')->count(),
        ];
    }

    // Create a new managed user
    public function create(array $data)
    {
        return ManagedUser::create($data);
    }

    // Update an existing managed user
    public function update(
        ManagedUser $managedUser,
        array $data
    ) {
        $managedUser->update($data);

        return $managedUser;
    }
}
