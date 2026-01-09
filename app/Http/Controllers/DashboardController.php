<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Models\Radacct;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display dashboard with statistics
     */
    public function index()
    {
        // Total subscribers
        $totalSubscribers = Subscriber::count();

        // Online now (active sessions without stop time)
        $onlineNow = Radacct::active()->distinct('username')->count('username');

        // Expiring soon (within 7 days)
        $expiringSoon = Subscriber::where('status', 'active')
            ->whereBetween('end_date', [
                Carbon::now(),
                Carbon::now()->addDays(7)
            ])
            ->count();

        // Expired subscriptions
        $expired = Subscriber::where('status', 'expired')->count();

        // Get network activity data for chart (last 7 days)
        $networkActivity = $this->getNetworkActivityData();

        return view('admin.dashboard.index', compact(
            'totalSubscribers',
            'onlineNow',
            'expiringSoon',
            'expired',
            'networkActivity'
        ));
    }

    /**
     * Get network activity data for the last 7 days
     */
    protected function getNetworkActivityData()
    {
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);

            $dailyData = Radacct::whereDate('acctstarttime', $date)
                ->selectRaw('
                    COUNT(DISTINCT username) as unique_users,
                    SUM(acctinputoctets + acctoutputoctets) as total_bytes
                ')
                ->first();

            $data[] = [
                'date' => $date->format('Y-m-d'),
                'users' => $dailyData->unique_users ?? 0,
                'data_mb' => round(($dailyData->total_bytes ?? 0) / (1024 * 1024), 2),
            ];
        }

        return $data;
    }

    /**
     * Get API data for dashboard (AJAX)
     */
    public function stats()
    {
        return response()->json([
            'total_subscribers' => Subscriber::count(),
            'online_now' => Radacct::active()->distinct('username')->count('username'),
            'expiring_soon' => Subscriber::where('status', 'active')
                ->whereBetween('end_date', [
                    Carbon::now(),
                    Carbon::now()->addDays(7)
                ])
                ->count(),
            'expired' => Subscriber::where('status', 'expired')->count(),
            'active' => Subscriber::where('status', 'active')->count(),
            'suspended' => Subscriber::where('status', 'suspended')->count(),
        ]);
    }
}
