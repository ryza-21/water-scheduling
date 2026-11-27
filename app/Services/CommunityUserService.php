<?php

namespace App\Services;
use App\Models\AccessRequest;
use App\Models\WaterSource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CommunityUserService
{
    /**
     * Get dashboard data for the logged-in community user.
     */
    public function getDashboardData(int $userId): array
    {
        $pendingRequests = AccessRequest::where('user_id', $userId)
            ->where('status', 'Pending')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($request) {
                return [
                    'id' => $request->request_code,
                    'source' => $request->requested_source,
                    'date' => $request->preferred_date
                        ? $request->preferred_date->format('Y-m-d')
                        : '-',
                    'status' => $request->status,
                ];
            })
            ->toArray();

        $upcomingSchedules = AccessRequest::where('user_id', $userId)
            ->where('status', 'Approved')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($schedule) {
                return [
                    'source' => $schedule->requested_source,
                    'schedule' => $schedule->preferred_date
                        ? $schedule->preferred_date->format('F d, Y') . ' (Approved Slot)'
                        : 'Scheduled',
                    'status' => 'Scheduled',
                ];
            })
            ->toArray();

        return [
            'pendingRequests' => $pendingRequests,
            'upcomingSchedules' => $upcomingSchedules,
        ];
    }

    /**
     * Get water sources for the request form.
     */
    public function getRequestFormWaterSources()
    {
        return WaterSource::query()
            ->select(['id', 'source_name', 'location'])
            ->orderBy('source_name', 'asc')
            ->get();
    }

    /**
     * Get water sources for the water sources page.
     */
    public function getAllWaterSources()
    {
        return WaterSource::query()
            ->select([
                'id',
                'source_name',
                'location',
                'capacity',
                'status',
            ])
            ->orderBy('source_name', 'asc')
            ->get();
    }

    /**
     * Submit a water access request.
     */
    public function submitWaterAccessRequest(
        int $userId,
        string $userName,
        string $userEmail,
        array $data
    ): AccessRequest {
        return DB::transaction(function () use (
            $userId,
            $userName,
            $userEmail,
            $data
        ) {
            $waterSource = WaterSource::findOrFail(
                $data['water_source_id']
            );

            return AccessRequest::create([
                'request_code' => 'REQ-' . strtoupper((string) Str::uuid()),
                'user_id' => $userId,
                'user_name' => $userName,
                'user_email' => $userEmail,
                'water_source_id' => $waterSource->id,
                'requested_source' => $waterSource->source_name,
                'preferred_date' => $data['preferred_date'],
                'purpose' => $data['purpose'],
                'estimated_volume' => $data['estimated_volume'] ?? null,
                'status' => 'Pending',
                'submitted_at' => now(),
            ]);
        });
    }

    /**
     * Get the logged-in user's requests.
     */
    public function getMyRequests(int $userId)
    {
        return AccessRequest::where('user_id', $userId)
            ->latest()
            ->paginate(10);
    }

    /**
     * Get the logged-in user's approved schedules.
     */
    public function getMySchedule(int $userId)
    {
        return AccessRequest::where('user_id', $userId)
            ->where('status', 'Approved')
            ->latest()
            ->paginate(10);
    }

    /**
     * Get the logged-in user's access history.
     */
    public function getAccessHistory(int $userId)
    {
        return AccessRequest::where('user_id', $userId)
            ->whereIn('status', [
                'Completed',
                'Rejected',
                'Declined',
                'Cancelled',
                'Approved',
            ])
            ->latest()
            ->paginate(10);
    }
}
