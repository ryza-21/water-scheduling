<?php

namespace App\Services;
use App\Models\AccessRequest;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ScheduleService
{
    // Retrieve approved access requests with their schedules
    public function getApprovedRequests()
    {
        return AccessRequest::with('schedule')
            ->where('status', 'Approved')
            ->latest()
            ->get();
    }

    // Save or update a schedule
    public function saveSchedule(
        AccessRequest $accessRequest,
        array $data
    ) {
        // Format the start and end times
        $formattedStartTime = Carbon::createFromFormat(
            'H:i',
            $data['start_time']
        )->format('h:i A');

        $formattedEndTime = Carbon::createFromFormat(
            'H:i',
            $data['end_time']
        )->format('h:i A');

        $timeSlot = $formattedStartTime . ' - ' . $formattedEndTime;

        // Find the existing schedule
        $existingScheduleId = Schedule::where(
            'access_request_id',
            $accessRequest->id
        )->value('id');

        // Check if the selected time slot is already taken
        $slotTaken = Schedule::where(
            'schedule_date',
            $data['schedule_date']
        )
            ->where('time_slot', $timeSlot)
            ->where('status', 'Scheduled')
            ->when(
                $existingScheduleId,
                fn ($query) => $query->where(
                    'id',
                    '!=',
                    $existingScheduleId
                )
            )
            ->exists();

        if ($slotTaken) {
            return false;
        }

        // Save the schedule inside a database transaction
        return DB::transaction(function () use (
            $accessRequest,
            $data,
            $timeSlot
        ) {
            return Schedule::updateOrCreate(
                [
                    'access_request_id' => $accessRequest->id,
                ],
                [
                    'schedule_date' => $data['schedule_date'],
                    'time_slot' => $timeSlot,
                    'status' => 'Scheduled',
                ]
            );
        });
    }

    // Delete the schedule associated with an access request
    public function deleteSchedule(
        AccessRequest $accessRequest
    ) {
        return $accessRequest->schedule()->delete();
    }
}
