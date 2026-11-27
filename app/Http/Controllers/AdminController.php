<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\WaterSource;
use App\Models\ManagedUser;
use App\Models\AccessRequest;

use App\Services\DashboardService;
use App\Services\WaterSourceService;
use App\Services\AccessRequestService;
use App\Services\ScheduleService;
use App\Services\ManagedUserService;
use App\Services\ReportService;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard(DashboardService $dashboardService)
    {
        $data = $dashboardService->getDashboardData();

        return view('admin.dashboard', $data);
    }


    /*
    |--------------------------------------------------------------------------
    | WATER SOURCES
    |--------------------------------------------------------------------------
    */

    public function waterSources(WaterSourceService $waterSourceService)
    {
        $waterSources = $waterSourceService->getAll();

        return view('admin.water-sources', compact('waterSources'));
    }

    public function storeWaterSource(
        Request $request,
        WaterSourceService $waterSourceService
    ) {
        $validated = $request->validate([
            'source_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|string|max:255',
            'status' => 'required|in:Active,Maintenance',
        ]);

        $waterSourceService->create($validated);

        return redirect()
            ->route('admin.water-sources')
            ->with('success', 'Water source added successfully.');
    }

    public function updateWaterSource(
        Request $request,
        WaterSource $waterSource,
        WaterSourceService $waterSourceService
    ) {
        $validated = $request->validate([
            'source_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|string|max:255',
            'status' => 'required|in:Active,Maintenance',
        ]);

        $waterSourceService->update($waterSource, $validated);

        return redirect()
            ->route('admin.water-sources')
            ->with('success', 'Water source updated successfully.');
    }

    public function deleteWaterSource(
        WaterSource $waterSource,
        WaterSourceService $waterSourceService
    ) {
        $waterSourceService->delete($waterSource);

        return redirect()
            ->route('admin.water-sources')
            ->with('success', 'Water source deleted successfully.');
    }

    public function restoreWaterSource(
        int $id,
        WaterSourceService $waterSourceService
    ) {
        $waterSourceService->restore($id);

        return redirect()
            ->route('admin.water-sources')
            ->with('success', 'Water source restored successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | ACCESS REQUESTS
    |--------------------------------------------------------------------------
    */

    public function accessRequests(
        AccessRequestService $accessRequestService
    ) {
        $requests = $accessRequestService->getAll();

        return view('admin.access-requests', compact('requests'));
    }

    public function updateAccessRequestStatus(
        Request $request,
        AccessRequest $accessRequest,
        AccessRequestService $accessRequestService
    ) {
        $validated = $request->validate([
            'status' => 'required|in:Approved,Declined',
        ]);

        $updated = $accessRequestService->updateStatus(
            $accessRequest,
            $validated['status']
        );

        if (!$updated) {
            return redirect()
                ->route('admin.access-requests')
                ->with('error', 'This request has already been processed.');
        }

        return redirect()
            ->route('admin.access-requests')
            ->with('success', 'Access request status updated successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | ACCESS RECORDS
    |--------------------------------------------------------------------------
    */

    public function accessRecords(
        Request $request,
        AccessRequestService $accessRequestService
    ) {
        $filters = $request->only([
            'status',
            'source',
        ]);

        $records = $accessRequestService->getAccessRecords($filters);

        return view('admin.access-records', compact('records'));
    }


    /*
    |--------------------------------------------------------------------------
    | REQUEST APPROVALS
    |--------------------------------------------------------------------------
    */

    public function requestApprovals()
    {
        return view('admin.request-approvals');
    }


    /*
    |--------------------------------------------------------------------------
    | SCHEDULE MANAGEMENT
    |--------------------------------------------------------------------------
    */

    public function scheduleManagement(
        ScheduleService $scheduleService
    ) {
        $requests = $scheduleService->getApprovedRequests();

        return view('admin.schedule-management', compact('requests'));
    }

    public function saveSchedule(
        Request $request,
        AccessRequest $accessRequest,
        ScheduleService $scheduleService
    ) {
        abort_unless(
            $accessRequest->status === 'Approved',
            422,
            'Only approved requests can be scheduled.'
        );

        $validated = $request->validate([
            'schedule_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
        ]);

        $saved = $scheduleService->saveSchedule(
            $accessRequest,
            $validated
        );

        if (!$saved) {
            return back()
                ->withInput()
                ->withErrors([
                    'end_time' => 'This time slot is already assigned on that date.',
                ]);
        }

        return redirect()
            ->route('admin.schedule-management')
            ->with('success', 'Schedule saved successfully.');
    }

    public function deleteSchedule(
        AccessRequest $accessRequest,
        ScheduleService $scheduleService
    ) {
        $scheduleService->deleteSchedule($accessRequest);

        return redirect()
            ->route('admin.schedule-management')
            ->with('success', 'Schedule removed successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT
    |--------------------------------------------------------------------------
    */

    public function userManagement(
        ManagedUserService $managedUserService
    ) {
        $data = $managedUserService->getUserStatistics();

        return view('admin.user-management', $data);
    }

    public function storeManagedUser(
        Request $request,
        ManagedUserService $managedUserService
    ) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:managed_users,email',
            'role' => 'required|in:Water Seeker,Administrator',
            'status' => 'required|in:Active,Inactive',
        ]);

        $managedUserService->create($validated);

        return redirect()
            ->route('admin.user-management')
            ->with('success', 'User account added successfully.');
    }

    public function updateManagedUser(
        Request $request,
        ManagedUser $managedUser,
        ManagedUserService $managedUserService
    ) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('managed_users', 'email')
                    ->ignore($managedUser->id),
            ],
            'role' => 'required|in:Water Seeker,Administrator',
            'status' => 'required|in:Active,Inactive',
        ]);

        $managedUserService->update($managedUser, $validated);

        return redirect()
            ->route('admin.user-management')
            ->with('success', 'User account updated successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | REPORTS
    |--------------------------------------------------------------------------
    */

    public function reports(
        Request $request,
        ReportService $reportService
    ) {
        $filters = $request->only([
            'month',
            'search',
            'status',
            'source',
        ]);

        $data = $reportService->getReportsData($filters);

        return view('admin.reports', $data);
    }

    public function exportReportsPdf(
        Request $request,
        ReportService $reportService
    ) {
        $filters = $request->only([
            'month',
            'search',
            'status',
            'source',
        ]);

        $reports = $reportService->getPdfReports($filters);

        $pdf = app('dompdf.wrapper');

        $pdf->loadView('admin.reports-pdf', compact('reports'));

        return $pdf->download(
            'water-access-reports-' . now()->format('Y-m-d') . '.pdf'
        );
    }

    public function exportReportsExcel(
        Request $request,
        ReportService $reportService
    ) {
        $filters = $request->only([
            'month',
            'search',
            'status',
            'source',
        ]);

        $reports = $reportService->getCsvReports($filters);

        $filename = 'water-access-reports-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($reports) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Request Code',
                'User Name',
                'Water Source',
                'Date Submitted',
                'Status',
            ]);

            foreach ($reports as $item) {
                fputcsv($file, [
                    $item->request_code ?? 'N/A',
                    $item->user_name ?? 'N/A',
                    $item->requested_source ?? 'N/A',
                    $item->submitted_at ?? 'N/A',
                    $item->status ?? 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
