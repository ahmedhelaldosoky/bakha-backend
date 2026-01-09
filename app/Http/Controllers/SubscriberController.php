<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Models\Package;
use App\Models\IpPool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SubscriberController extends Controller
{
    /**
     * Display a listing of subscribers
     */
    public function index(Request $request)
    {
        $query = Subscriber::with(['package', 'creator']);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by package
        if ($request->has('package_id')) {
            $query->where('package_id', $request->package_id);
        }

        $subscribers = $query->orderBy('created_at', 'desc')->paginate(20);
        $packages = Package::where('is_active', true)->get();

        return view('admin.subscribers.index', compact('subscribers', 'packages'));
    }

    /**
     * Show the form for creating a new subscriber
     */
    public function create()
    {
        $packages = Package::where('is_active', true)->get();
        $availableIps = IpPool::available()->get();

        return view('admin.subscribers.create', compact('packages', 'availableIps'));
    }

    /**
     * Store a newly created subscriber
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:subscribers|max:64',
            'password' => 'required|string|min:6',
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'national_id' => 'nullable|string|max:50',
            'package_id' => 'required|exists:packages,id',
            'static_ip' => 'nullable|ip',
            'mac_address' => 'nullable|string|max:17',
            'notes' => 'nullable|string',
            'auto_renew' => 'boolean',
        ]);

        $validated['password'] = $request->password;
        $validated['created_by'] = Auth::id();
        $validated['status'] = 'pending';

        $subscriber = Subscriber::create($validated);

        // Activate if requested
        if ($request->has('activate_now') && $request->activate_now) {
            $subscriber->activate();
        }

        // Assign IP if selected
        if ($request->has('ip_pool_id') && $request->ip_pool_id) {
            $ip = IpPool::find($request->ip_pool_id);
            if ($ip && $ip->isAvailable()) {
                $ip->assignTo($subscriber);
            }
        }

        return redirect()
            ->route('subscribers.index')
            ->with('success', 'تم إضافة المشترك بنجاح');
    }

    /**
     * Display the specified subscriber
     */
    public function show(Subscriber $subscriber)
    {
        $subscriber->load(['package', 'creator', 'assignedIp', 'sessions']);

        // Get usage statistics
        $stats = [
            'total_sessions' => $subscriber->sessions()->count(),
            'active_sessions' => $subscriber->sessions()->active()->count(),
            'total_data_usage' => $subscriber->getTotalDataUsage(),
            'days_remaining' => $subscriber->daysRemaining(),
            'is_online' => $subscriber->isOnline(),
        ];

        // Get recent sessions
        $recentSessions = $subscriber->sessions()
            ->orderBy('acctstarttime', 'desc')
            ->limit(10)
            ->get();

        return view('admin.subscribers.show', compact('subscriber', 'stats', 'recentSessions'));
    }

    /**
     * Show the form for editing subscriber
     */
    public function edit(Subscriber $subscriber)
    {
        $packages = Package::where('is_active', true)->get();
        $availableIps = IpPool::available()->get();

        return view('admin.subscribers.edit', compact('subscriber', 'packages', 'availableIps'));
    }

    /**
     * Update the specified subscriber
     */
    public function update(Request $request, Subscriber $subscriber)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'national_id' => 'nullable|string|max:50',
            'package_id' => 'required|exists:packages,id',
            'static_ip' => 'nullable|ip',
            'mac_address' => 'nullable|string|max:17',
            'notes' => 'nullable|string',
            'auto_renew' => 'boolean',
        ]);

        // Update password if provided
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:6']);
            $validated['password'] = $request->password;
        }

        $subscriber->update($validated);

        // Update RADIUS entries if package changed
        if ($request->package_id != $subscriber->package_id && $subscriber->isActive()) {
            $subscriber->createRadiusEntries();
        }

        return redirect()
            ->route('subscribers.index')
            ->with('success', 'تم تحديث المشترك بنجاح');
    }

    /**
     * Activate subscriber
     */
    public function activate(Subscriber $subscriber)
    {
        $subscriber->activate();

        return redirect()
            ->back()
            ->with('success', 'تم تفعيل المشترك بنجاح');
    }

    /**
     * Suspend subscriber
     */
    public function suspend(Subscriber $subscriber)
    {
        $subscriber->suspend();

        return redirect()
            ->back()
            ->with('success', 'تم إيقاف المشترك بنجاح');
    }

    /**
     * Renew subscription
     */
    public function renew(Subscriber $subscriber)
    {
        $subscriber->renew();

        return redirect()
            ->back()
            ->with('success', 'تم تجديد الاشتراك بنجاح');
    }

    /**
     * Delete subscriber
     */
    public function destroy(Subscriber $subscriber)
    {
        // Remove RADIUS entries
        $subscriber->removeRadiusEntries();

        // Release assigned IP
        if ($subscriber->assignedIp) {
            $subscriber->assignedIp->release();
        }

        $subscriber->delete();

        return redirect()
            ->route('subscribers.index')
            ->with('success', 'تم حذف المشترك بنجاح');
    }

    /**
     * Disconnect subscriber session
     */
    public function disconnect(Subscriber $subscriber)
    {
        // This would typically interact with RADIUS server
        // For now, we'll just mark the session as stopped
        $subscriber->sessions()
            ->active()
            ->update([
                'acctstoptime' => now(),
                'acctterminatecause' => 'Admin-Disconnect'
            ]);

        return redirect()
            ->back()
            ->with('success', 'تم قطع الاتصال بنجاح');
    }
}
