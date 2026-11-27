<?php

namespace App\Services;
use App\Models\AccessRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
class ReportService
{
    // Retrieve report data with monthly filtering and statistics
    public function getReportsData(array $filters = [])
    {
        $month = $filters['month'] ?? now()->format('Y-m');

        // Validate the selected month
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = now()->format('Y-m');
        }

        $parsedMonth = Carbon::createFromFormat('!Y-m', $month);

        $startDate = $parsedMonth->copy()->startOfMonth();
        $endDate = $parsedMonth->copy()->endOfMonth();

        $baseQuery = AccessRequest::query()
            ->whereBetween('submitted_at', [$startDate, $endDate]);

        // Search reports
        if ($this->hasFilter($filters, 'search')) {
            $search = $filters['search'];

            $baseQuery->where(function ($query) use ($search) {
                $query->where('request_code', 'like', "%{$search}%")
                    ->orWhere('user_name', 'like', "%{$search}%")
                    ->orWhere('requested_source', 'like', "%{$search}%");
            });
        }

        // Calculate report statistics
        $totalRequests = (clone $baseQuery)->count();

        $approvedCount = (clone $baseQuery)
            ->where('status', 'Approved')
            ->count();

        $pendingCount = (clone $baseQuery)
            ->where('status', 'Pending')
            ->count();

        $rejectedCount = (clone $baseQuery)
            ->whereIn('status', ['Rejected', 'Declined'])
            ->count();

        // Generate water source summary
        $sourceSummary = (clone $baseQuery)
            ->get()
            ->groupBy('requested_source')
            ->map(function ($items, $source) {
                return [
                    'source' => $source ?: 'Unknown Source',
                    'total' => $items->count(),

                    'approved' => $items
                        ->where('status', 'Approved')
                        ->count(),

                    'pending' => $items
                        ->where('status', 'Pending')
                        ->count(),

                    'rejected' => $items
                        ->whereIn('status', ['Rejected', 'Declined'])
                        ->count(),
                ];
            })
            ->values();

        // Retrieve filtered reports
        $query = clone $baseQuery;

        $query->with('schedule');

        if (
            $this->hasFilter($filters, 'status') &&
            $filters['status'] !== 'all'
        ) {
            if ($filters['status'] === 'Rejected') {
                $query->whereIn('status', ['Rejected', 'Declined']);
            } else {
                $query->where('status', $filters['status']);
            }
        }

        if (
            $this->hasFilter($filters, 'source') &&
            $filters['source'] !== 'all'
        ) {
            $query->where(
                'requested_source',
                $filters['source']
            );
        }

        $requests = $query->orderByDesc('submitted_at')->get();

        $monthName = $parsedMonth->format('F Y');

        return [
            'requests' => $requests,
            'totalRequests' => $totalRequests,
            'approvedCount' => $approvedCount,
            'pendingCount' => $pendingCount,
            'rejectedCount' => $rejectedCount,
            'sourceSummary' => $sourceSummary,
            'month' => $month,
            'monthName' => $monthName,
        ];
    }

    // Retrieve reports for PDF export
    public function getPdfReports(array $filters = [])
    {
        $query = AccessRequest::query()->with('schedule');

        $this->applyExportFilters($query, $filters);

        return $query->orderByDesc('submitted_at')->get();
    }

    // Retrieve reports for CSV export
    public function getCsvReports(array $filters = [])
    {
        $query = AccessRequest::query();

        $this->applyExportFilters($query, $filters);

        return $query->get();
    }

    // Apply search, status, source, and month filters
    private function applyExportFilters(Builder $query, array $filters): void
    {
        if ($this->hasFilter($filters, 'search')) {
            $search = $filters['search'];

            $query->where(function ($query) use ($search) {
                $query->where('request_code', 'like', "%{$search}%")
                    ->orWhere('user_name', 'like', "%{$search}%")
                    ->orWhere('requested_source', 'like', "%{$search}%");
            });
        }

        if (
            $this->hasFilter($filters, 'status') &&
            $filters['status'] !== 'all'
        ) {
            if ($filters['status'] === 'Rejected') {
                $query->whereIn('status', ['Rejected', 'Declined']);
            } else {
                $query->where('status', $filters['status']);
            }
        }

        if (
            $this->hasFilter($filters, 'source') &&
            $filters['source'] !== 'all'
        ) {
            $query->where(
                'requested_source',
                $filters['source']
            );
        }

        if ($this->hasFilter($filters, 'month')) {
            $date = Carbon::parse($filters['month']);

            $query->whereMonth(
                'submitted_at',
                $date->month
            )->whereYear(
                'submitted_at',
                $date->year
            );
        }
    }

    // Check if a filter has a value
  private function hasFilter(array $filters, string $key): bool
    {
        return isset($filters[$key]) && $filters[$key] !== '';
    }
}
