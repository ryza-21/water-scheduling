<?php

namespace App\Http\Controllers; 
use App\Services\CommunityUserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommunityUserController extends Controller
{
    protected CommunityUserService $communityUserService;

    public function __construct(CommunityUserService $communityUserService)
    {
        $this->communityUserService = $communityUserService;
    }

    /**
     * Community User Dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();

        $data = $this->communityUserService->getDashboardData($user->id);

        return view('user.dashboard', [
            'pendingRequests' => $data['pendingRequests'],
            'upcomingSchedules' => $data['upcomingSchedules'],
            'userName' => $user->name,
        ]);
    }

    /**
     * Create Access Request Form
     */
    public function createRequest()
    {
        $waterSources = $this->communityUserService
            ->getRequestFormWaterSources();

        return view('user.request-access', compact('waterSources'));
    }

    /**
     * Display Water Sources
     */
    public function waterSources()
    {
        $waterSources = $this->communityUserService
            ->getAllWaterSources();

        return view('user.water-sources', compact('waterSources'));
    }

    /**
     * Store Water Access Request
     */
    public function storeWaterAccess(Request $request)
    {
        $validated = $request->validate([
            'water_source_id' => [
                'required',
                'integer',
                'exists:water_sources,id',
            ],
            'preferred_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'purpose' => [
                'required',
                'string',
                'max:2000',
            ],
            'estimated_volume' => [
                'nullable',
                'string',
                'max:191',
            ],
        ]);

        $user = Auth::user();

        $newRequest = $this->communityUserService
            ->submitWaterAccessRequest(
                $user->id,
                $user->name,
                $user->email,
                $validated
            );

        return redirect()
            ->route('user.request-access')
            ->with('success', 'Your water access request has been submitted successfully.')
            ->with('request_code', $newRequest->request_code);
    }

    /**
     * Display Own Requests Only
     */
    public function myRequests()
    {
        $requests = $this->communityUserService
            ->getMyRequests(Auth::id());

        return view('user.my-requests', compact('requests'));
    }

    /**
     * Display Own Schedules Only
     */
    public function mySchedule()
    {
        $requests = $this->communityUserService
            ->getMySchedule(Auth::id());

        return view('user.my-schedule', compact('requests'));
    }

    /**
     * Display Own Access History Only
     */
    public function accessHistory()
    {
        $requests = $this->communityUserService
            ->getAccessHistory(Auth::id());

        return view('user.access-history', compact('requests'));
    }
}
