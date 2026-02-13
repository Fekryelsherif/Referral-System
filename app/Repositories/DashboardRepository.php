<?php

namespace App\Repositories;

use App\Models\{
    Customer,
    Referral,
    CustomerPoint,
    PointLog,
    ReferralPath
};
use Carbon\Carbon;

class DashboardRepository
{
    public function adminStats(): array
    {
        return [
            'customers count' => Customer::count(),
            'referrals count' => ReferralPath::descendant()->count(),
            'total points' => CustomerPoint::sum('total_points'),
        ];
    }

    public function topCustomers(int $limit = 10)
    {
        return Customer::query()
            ->with('points')
            ->orderByDesc(
                CustomerPoint::select('total_points')
                    ->whereColumn('customer_id', 'customers.id')
            )
            ->limit($limit)
            ->get();
    }

    public function referralTree(int $customerId)
    {
        return ReferralPath::query()
            ->where('ancestor_id', $customerId)
            ->orderBy('level')
            ->get();
    }

    public function employeeStats(int $employeeId): array
    {
        $customers = Customer::where('employee_id', $employeeId)->pluck('id');

        return [
            'customers count' => $customers->count(),
            'total points' => CustomerPoint::whereIn('customer_id', $customers)->sum('total_points'),
        ];
    }

    public function employeeLogs(int $employeeId)
    {
        $customers = Customer::where('employee_id', $employeeId)->pluck('id');

        return PointLog::whereIn('customer_id', $customers)
            ->latest()
            ->get();
    }
}
