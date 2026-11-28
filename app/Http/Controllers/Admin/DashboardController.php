<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Review;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Date Filter

        $period = $request->input('period', '14');

        if (!in_array($period, ['today', '7', '14', '30', 'month', 'all'], true)) {
            $period = '14';
        }

        $endDate = now()->endOfDay();

        $startDate = match ($period) {
            'today' => now()->startOfDay(),
            '7'     => now()->subDays(6)->startOfDay(),
            '14'    => now()->subDays(13)->startOfDay(),
            '30'    => now()->subDays(29)->startOfDay(),
            'month' => now()->startOfMonth(),
            'all'   => null,
        };


        // 2. Filtered Queries

        $visitorsQuery = User::where('role', 'visitor');

        $bookingsQuery = Booking::query();

        $paymentsQuery = Payment::where('status', 'paid');

        if ($startDate !== null) {

            $visitorsQuery->whereBetween(
                'created_at',
                [$startDate, $endDate]
            );

            $bookingsQuery->whereBetween(
                'created_at',
                [$startDate, $endDate]
            );

            $paymentsQuery->whereBetween(
                'paid_at',
                [$startDate, $endDate]
            );
        }


        // 3. Dashboard Statistics

        $totalVisitors = (clone $visitorsQuery)->count();

        $totalBookings = (clone $bookingsQuery)->count();

        $totalRevenue = (clone $paymentsQuery)->sum('amount');


        // 4. Current Statistics - Not Filtered

        $waitingVisitors = Booking::where('status', 'waiting')
            ->sum('visitor_count');

        $pendingStaff = User::where('role', 'staff')
            ->where('status', 'pending')
            ->count();

        $pendingReviews = Review::where('approval_status', 'pending')
            ->count();


        // 5. Search, Filter and Sort

        $search = trim($request->string('search')->toString());

        $status = $request->input('status', 'all');

        $sort = $request->input('sort', 'desc');


        // Validate Status

        if (!in_array($status, [
            'all',
            'confirmed',
            'waiting',
            'inside',
            'completed',
            'cancelled',
            'absent'
        ], true)) {
            $status = 'all';
        }


        // Validate Sort

        if (!in_array($sort, ['asc', 'desc'], true)) {
            $sort = 'desc';
        }


        // 6. Recent Bookings

        $recentBookingsQuery = (clone $bookingsQuery)
            ->with(['user', 'timeSlot']);


        // Search by Booking Number or Visitor Name

        if ($search !== '') {

            $recentBookingsQuery->where(function ($query) use ($search) {

                $query->where(
                    'booking_number',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhereHas('user', function ($userQuery) use ($search) {

                    $userQuery->where(
                        'name',
                        'like',
                        '%' . $search . '%'
                    );
                });
            });
        }


        // Filter by Status

        if ($status !== 'all') {
            $recentBookingsQuery->where('status', $status);
        }


        // Sort and Pagination

        $recentBookings = $recentBookingsQuery
            ->orderBy('created_at', $sort)
            ->orderBy('id', $sort)
            ->paginate(5)
            ->withQueryString();


        // 7. Bookings By Status - Eloquent & Collections

        $bookingStatuses = (clone $bookingsQuery)
            ->get(['status'])
            ->groupBy('status')
            ->map(function ($bookings) {
                return $bookings->count();
            });


        // 8. Completion Rate

        $completedBookings = (int) (
            $bookingStatuses['completed'] ?? 0
        );

        $completionRate = $totalBookings > 0
            ? round(($completedBookings / $totalBookings) * 100, 1)
            : 0;


        // 9. Revenue Chart - Eloquent & Collections

        $dailyRevenue = (clone $paymentsQuery)
            ->whereNotNull('paid_at')
            ->orderBy('paid_at')
            ->get(['paid_at', 'amount'])
            ->groupBy(function ($payment) {

                return Carbon::parse($payment->paid_at)
                    ->format('Y-m-d');

            })
            ->map(function ($payments) {

                return $payments->sum('amount');

            });


        $revenueLabels = []; //للتواريخ

        $revenueValues = [];  //للمبالغ


        if ($period === 'all') {

            foreach ($dailyRevenue as $date => $total) {

                $revenueLabels[] = Carbon::parse($date)
                    ->format('d M Y');

                $revenueValues[] = (float) $total;
            }

        } else {

            $date = $startDate->copy();

            while ($date->lte($endDate)) {

                $revenueLabels[] = $date->format('d M');

                $revenueValues[] = (float) (
                    $dailyRevenue[$date->format('Y-m-d')] ?? 0
                );

                $date->addDay();
            }
        }


        // 10. Return JSON Response

        return response()->json(compact(
            'period',
            'search',
            'status',
            'sort',
            'totalVisitors',
            'totalBookings',
            'totalRevenue',
            'waitingVisitors',
            'pendingStaff',
            'pendingReviews',
            'recentBookings',
            'bookingStatuses',
            'completedBookings',
            'completionRate',
            'revenueLabels',
            'revenueValues'
        ), 200);
    }
}
