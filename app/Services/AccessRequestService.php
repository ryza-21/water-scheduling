<?php

namespace App\Services;
use App\Models\AccessRequest;

class AccessRequestService
{
    // Retrieve all access requests
    public function getAll()
    {
        return AccessRequest::latest()->get();
    }

    // Retrieve access records with filtering
    public function getAccessRecords(array $filters = [])
    {
        $query = AccessRequest::query()->with('schedule');

        if (
            !empty($filters['status']) &&
            $filters['status'] !== 'all'
        ) {
            $query->where('status', $filters['status']);
        }

        if (
            !empty($filters['source']) &&
            $filters['source'] !== 'all'
        ) {
            $query->where(
                'requested_source',
                $filters['source']
            );
        }

        return $query->latest('submitted_at')->get();
    }

    // Update the status of an access request
    public function updateStatus(
        AccessRequest $accessRequest,
        string $status
    ) {
        // Only pending requests can be processed
        if ($accessRequest->status !== 'Pending') {
            return false;
        }

        $accessRequest->update([
            'status' => $status,
        ]);

        return true;
    }
}

