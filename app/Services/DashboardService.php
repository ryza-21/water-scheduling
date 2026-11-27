<?php

namespace App\Services;
use App\Models\AccessRecord;
use App\Models\AccessRequest;
use App\Models\WaterSource;

class DashboardService
{
    public function getDashboardData()
    {
        return [
            'pendingApprovalsCount' => AccessRequest::where(
                'status',
                'Pending'
            )->count(),

            'activeSourcesCount' => WaterSource::where(
                'status',
                'Active'
            )->count(),

            'accessRecordsCount' => AccessRecord::count(),

            'activityLogs' => AccessRequest::latest()
                ->take(4)
                ->get(),

            'pendingRequests' => AccessRequest::where(
                'status',
                'Pending'
            )->latest()->take(2)->get(),
        ];
    }
}
