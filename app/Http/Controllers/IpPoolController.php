<?php

namespace App\Http\Controllers;

use App\Models\IpPool;
use App\Models\Nas;
use Illuminate\Http\Request;

class IpPoolController extends Controller
{
    /**
     * Display a listing of IP pools
     */
    public function index(Request $request)
    {
        $query = IpPool::with(['nas', 'subscriber']);

        // Filter by pool name
        if ($request->has('pool_name')) {
            $query->where('pool_name', $request->pool_name);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $ipPools = $query->orderBy('pool_name')->orderBy('ip_address')->paginate(50);

        $poolNames = IpPool::distinct('pool_name')->pluck('pool_name');
        $nasList = Nas::where('is_active', true)->get();

        return view('admin.ip-pools.index', compact('ipPools', 'poolNames', 'nasList'));
    }

    /**
     * Show the form for creating a new IP pool
     */
    public function create()
    {
        $nasList = Nas::where('is_active', true)->get();

        return view('admin.ip-pools.create', compact('nasList'));
    }

    /**
     * Store a newly created IP pool
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pool_name' => 'required|string|max:30',
            'ip_address' => 'required|ip|unique:ip_pools',
            'subnet_mask' => 'required|ip',
            'gateway' => 'nullable|ip',
            'nas_id' => 'nullable|exists:nas,id',
        ]);

        IpPool::create($validated);

        return redirect()
            ->route('ip-pools.index')
            ->with('success', 'تم إضافة IP بنجاح');
    }

    /**
     * Bulk create IP addresses
     */
    public function bulkCreate(Request $request)
    {
        $validated = $request->validate([
            'pool_name' => 'required|string|max:30',
            'start_ip' => 'required|ip',
            'end_ip' => 'required|ip',
            'subnet_mask' => 'required|ip',
            'gateway' => 'nullable|ip',
            'nas_id' => 'nullable|exists:nas,id',
        ]);

        $startIp = ip2long($validated['start_ip']);
        $endIp = ip2long($validated['end_ip']);

        if ($startIp > $endIp) {
            return redirect()
                ->back()
                ->with('error', 'عنوان IP البداية يجب أن يكون أقل من عنوان النهاية');
        }

        $count = 0;
        for ($ip = $startIp; $ip <= $endIp; $ip++) {
            $ipAddress = long2ip($ip);

            // Check if IP already exists
            if (IpPool::where('ip_address', $ipAddress)->exists()) {
                continue;
            }

            IpPool::create([
                'pool_name' => $validated['pool_name'],
                'ip_address' => $ipAddress,
                'subnet_mask' => $validated['subnet_mask'],
                'gateway' => $validated['gateway'] ?? null,
                'nas_id' => $validated['nas_id'] ?? null,
            ]);

            $count++;
        }

        return redirect()
            ->route('ip-pools.index')
            ->with('success', "تم إضافة {$count} عنوان IP بنجاح");
    }

    /**
     * Update the specified IP pool
     */
    public function update(Request $request, IpPool $ipPool)
    {
        $validated = $request->validate([
            'pool_name' => 'required|string|max:30',
            'subnet_mask' => 'required|ip',
            'gateway' => 'nullable|ip',
            'nas_id' => 'nullable|exists:nas,id',
        ]);

        $ipPool->update($validated);

        return redirect()
            ->route('ip-pools.index')
            ->with('success', 'تم تحديث IP بنجاح');
    }

    /**
     * Release IP address
     */
    public function release(IpPool $ipPool)
    {
        $ipPool->release();

        return redirect()
            ->back()
            ->with('success', 'تم تحرير IP بنجاح');
    }

    /**
     * Delete IP pool
     */
    public function destroy(IpPool $ipPool)
    {
        // Check if IP is assigned
        if ($ipPool->status === 'assigned') {
            return redirect()
                ->back()
                ->with('error', 'لا يمكن حذف IP المعين لمشترك');
        }

        $ipPool->delete();

        return redirect()
            ->route('ip-pools.index')
            ->with('success', 'تم حذف IP بنجاح');
    }

    /**
     * Bulk delete IP pool
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'pool_name' => 'required|string',
        ]);

        $count = IpPool::where('pool_name', $validated['pool_name'])
            ->where('status', 'available')
            ->delete();

        return redirect()
            ->route('ip-pools.index')
            ->with('success', "تم حذف {$count} عنوان IP بنجاح");
    }
}
