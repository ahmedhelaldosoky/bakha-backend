<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use App\Models\Radacct;
use App\Models\Radpostauth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class RadiusApiController extends Controller
{
    /**
     * RADIUS Authorization endpoint
     * Checks if user can authenticate
     */
    public function authorize(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $subscriber = Subscriber::where('username', $username)->first();

        // Log authentication attempt
        Radpostauth::create([
            'username' => $username,
            'pass' => $password,
            'reply' => 'Access-Reject',
            'authdate' => now(),
            'nasipaddress' => $request->ip(),
        ]);

        // Check if subscriber exists
        if (!$subscriber) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        // Check password
        if ($subscriber->password !== $password) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid password'
            ], 401);
        }

        // Check if subscriber is active
        if (!$subscriber->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Account is not active',
                'status' => $subscriber->status
            ], 403);
        }

        // Check if subscription is expired
        if ($subscriber->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'Subscription expired',
                'end_date' => $subscriber->end_date
            ], 403);
        }

        // Update authentication log
        Radpostauth::where('username', $username)
            ->latest()
            ->first()
            ->update(['reply' => 'Access-Accept']);

        // Return success with subscriber details
        return response()->json([
            'success' => true,
            'message' => 'Access granted',
            'user' => [
                'username' => $subscriber->username,
                'package' => $subscriber->package->name_ar,
                'end_date' => $subscriber->end_date,
                'download_speed' => $subscriber->package->download_speed,
                'upload_speed' => $subscriber->package->upload_speed,
                'static_ip' => $subscriber->static_ip,
            ]
        ]);
    }

    /**
     * RADIUS Accounting endpoint
     * Handles accounting Start, Stop, Update
     */
    public function accounting(Request $request)
    {
        $acctType = $request->input('Acct-Status-Type'); // Start, Stop, Interim-Update
        $sessionId = $request->input('Acct-Session-Id');
        $username = $request->input('User-Name');

        switch ($acctType) {
            case 'Start':
                return $this->accountingStart($request);

            case 'Stop':
                return $this->accountingStop($request);

            case 'Interim-Update':
            case 'Update':
                return $this->accountingUpdate($request);

            default:
                return response()->json(['error' => 'Invalid accounting type'], 400);
        }
    }

    /**
     * Handle accounting Start
     */
    protected function accountingStart(Request $request)
    {
        $session = Radacct::create([
            'acctsessionid' => $request->input('Acct-Session-Id'),
            'acctuniqueid' => $request->input('Acct-Unique-Session-Id', uniqid()),
            'username' => $request->input('User-Name'),
            'nasipaddress' => $request->input('NAS-IP-Address'),
            'nasportid' => $request->input('NAS-Port-Id'),
            'nasporttype' => $request->input('NAS-Port-Type'),
            'acctstarttime' => now(),
            'framedipaddress' => $request->input('Framed-IP-Address'),
            'callingstationid' => $request->input('Calling-Station-Id'),
            'calledstationid' => $request->input('Called-Station-Id'),
            'connectinfo_start' => $request->input('Connect-Info'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Accounting Start recorded',
            'session_id' => $session->radacctid
        ]);
    }

    /**
     * Handle accounting Stop
     */
    protected function accountingStop(Request $request)
    {
        $session = Radacct::where('acctsessionid', $request->input('Acct-Session-Id'))
            ->where('username', $request->input('User-Name'))
            ->whereNull('acctstoptime')
            ->first();

        if (!$session) {
            return response()->json(['error' => 'Session not found'], 404);
        }

        $session->update([
            'acctstoptime' => now(),
            'acctsessiontime' => $request->input('Acct-Session-Time', 0),
            'acctinputoctets' => $request->input('Acct-Input-Octets', 0),
            'acctoutputoctets' => $request->input('Acct-Output-Octets', 0),
            'acctterminatecause' => $request->input('Acct-Terminate-Cause'),
            'connectinfo_stop' => $request->input('Connect-Info'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Accounting Stop recorded'
        ]);
    }

    /**
     * Handle accounting Update
     */
    protected function accountingUpdate(Request $request)
    {
        $session = Radacct::where('acctsessionid', $request->input('Acct-Session-Id'))
            ->where('username', $request->input('User-Name'))
            ->whereNull('acctstoptime')
            ->first();

        if (!$session) {
            return response()->json(['error' => 'Session not found'], 404);
        }

        $session->update([
            'acctupdatetime' => now(),
            'acctsessiontime' => $request->input('Acct-Session-Time', 0),
            'acctinputoctets' => $request->input('Acct-Input-Octets', 0),
            'acctoutputoctets' => $request->input('Acct-Output-Octets', 0),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Accounting Update recorded'
        ]);
    }

    /**
     * Check user status
     */
    public function checkUser($username)
    {
        $subscriber = Subscriber::where('username', $username)
            ->with('package')
            ->first();

        if (!$subscriber) {
            return response()->json(['error' => 'User not found'], 404);
        }

        return response()->json([
            'username' => $subscriber->username,
            'full_name' => $subscriber->full_name,
            'status' => $subscriber->status,
            'package' => $subscriber->package->name_ar,
            'start_date' => $subscriber->start_date,
            'end_date' => $subscriber->end_date,
            'days_remaining' => $subscriber->daysRemaining(),
            'is_online' => $subscriber->isOnline(),
            'total_data_usage' => $subscriber->getTotalDataUsage(),
        ]);
    }
}
