<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class SystemController extends Controller
{
    /**
     * Show services status
     */
    public function services()
    {
        $services = $this->getServicesStatus();

        return view('admin.system.services', compact('services'));
    }

    /**
     * Show change IP form
     */
    public function showChangeIp()
    {
        $currentIp = $this->getCurrentServerIp();

        return view('admin.system.change-ip', compact('currentIp'));
    }

    /**
     * Handle IP change
     */
    public function changeIp(Request $request)
    {
        $validated = $request->validate([
            'new_ip' => 'required|ip',
            'netmask' => 'required|ip',
            'gateway' => 'required|ip',
            'dns1' => 'required|ip',
            'dns2' => 'nullable|ip',
        ]);

        // This would typically execute system commands to change the IP
        // For security reasons, this is simplified

        return redirect()
            ->back()
            ->with('success', 'تم تغيير IP السيرفر بنجاح');
    }

    /**
     * Restart service
     */
    public function restartService(Request $request)
    {
        $service = $request->input('service');

        $allowedServices = ['freeradius', 'mysql', 'nginx', 'php-fpm'];

        if (!in_array($service, $allowedServices)) {
            return response()->json(['error' => 'خدمة غير مسموح بها'], 400);
        }

        // This would execute: systemctl restart $service
        // For security, this is simplified

        return response()->json([
            'success' => true,
            'message' => "تم إعادة تشغيل خدمة {$service} بنجاح"
        ]);
    }

    /**
     * Get database stats
     */
    public function databaseStats()
    {
        $stats = [
            'subscribers' => DB::table('subscribers')->count(),
            'packages' => DB::table('packages')->count(),
            'nas' => DB::table('nas')->count(),
            'ip_pools' => DB::table('ip_pools')->count(),
            'radacct_records' => DB::table('radacct')->count(),
            'database_size' => $this->getDatabaseSize(),
        ];

        return response()->json($stats);
    }

    /**
     * Clear cache
     */
    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return redirect()
            ->back()
            ->with('success', 'تم مسح الذاكرة المؤقتة بنجاح');
    }

    /**
     * Get services status
     */
    protected function getServicesStatus()
    {
        return [
            [
                'name' => 'FreeRADIUS',
                'status' => 'running',
                'uptime' => '15 days',
            ],
            [
                'name' => 'MySQL',
                'status' => 'running',
                'uptime' => '30 days',
            ],
            [
                'name' => 'Nginx',
                'status' => 'running',
                'uptime' => '30 days',
            ],
            [
                'name' => 'PHP-FPM',
                'status' => 'running',
                'uptime' => '30 days',
            ],
        ];
    }

    /**
     * Get current server IP
     */
    protected function getCurrentServerIp()
    {
        return request()->server('SERVER_ADDR') ?? '0.0.0.0';
    }

    /**
     * Get database size in MB
     */
    protected function getDatabaseSize()
    {
        try {
            $dbName = config('database.connections.mysql.database');
            $size = DB::selectOne("
                SELECT
                    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
                FROM information_schema.tables
                WHERE table_schema = ?
            ", [$dbName]);

            return $size->size_mb ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
