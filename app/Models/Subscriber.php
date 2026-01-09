<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Subscriber extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'username',
        'password',
        'full_name',
        'phone',
        'email',
        'address',
        'national_id',
        'package_id',
        'start_date',
        'end_date',
        'status',
        'static_ip',
        'mac_address',
        'notes',
        'balance',
        'auto_renew',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'balance' => 'decimal:2',
        'auto_renew' => 'boolean',
    ];

    /**
     * Get the package
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Get the creator user
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get assigned IP
     */
    public function assignedIp()
    {
        return $this->hasOne(IpPool::class);
    }

    /**
     * Get RADIUS check entries
     */
    public function radcheck()
    {
        return $this->hasMany(Radcheck::class, 'username', 'username');
    }

    /**
     * Get RADIUS reply entries
     */
    public function radreply()
    {
        return $this->hasMany(Radreply::class, 'username', 'username');
    }

    /**
     * Get accounting sessions
     */
    public function sessions()
    {
        return $this->hasMany(Radacct::class, 'username', 'username');
    }

    /**
     * Check if subscriber is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if subscription is expired
     */
    public function isExpired(): bool
    {
        if (!$this->end_date) {
            return false;
        }
        return Carbon::now()->greaterThan($this->end_date);
    }

    /**
     * Check if subscription is expiring soon (within 7 days)
     */
    public function isExpiringSoon(): bool
    {
        if (!$this->end_date) {
            return false;
        }
        $daysUntilExpiry = Carbon::now()->diffInDays($this->end_date, false);
        return $daysUntilExpiry >= 0 && $daysUntilExpiry <= 7;
    }

    /**
     * Get days remaining
     */
    public function daysRemaining(): int
    {
        if (!$this->end_date) {
            return 0;
        }
        return Carbon::now()->diffInDays($this->end_date, false);
    }

    /**
     * Activate subscriber
     */
    public function activate()
    {
        $this->update([
            'status' => 'active',
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays($this->package->duration_days),
        ]);

        // Create RADIUS entries
        $this->createRadiusEntries();
    }

    /**
     * Suspend subscriber
     */
    public function suspend()
    {
        $this->update(['status' => 'suspended']);
        $this->removeRadiusEntries();
    }

    /**
     * Renew subscription
     */
    public function renew()
    {
        $newEndDate = Carbon::parse($this->end_date)->addDays($this->package->duration_days);

        $this->update([
            'status' => 'active',
            'end_date' => $newEndDate,
        ]);

        $this->createRadiusEntries();
    }

    /**
     * Create RADIUS entries for authentication
     */
    protected function createRadiusEntries()
    {
        // Delete existing entries
        $this->removeRadiusEntries();

        // Create authentication entry
        Radcheck::create([
            'username' => $this->username,
            'attribute' => 'Cleartext-Password',
            'op' => ':=',
            'value' => $this->password,
        ]);

        // Create speed limit entries if specified
        if ($this->package->download_speed) {
            Radreply::create([
                'username' => $this->username,
                'attribute' => 'WISPr-Bandwidth-Max-Down',
                'op' => '=',
                'value' => $this->convertSpeedToBytes($this->package->download_speed),
            ]);
        }

        if ($this->package->upload_speed) {
            Radreply::create([
                'username' => $this->username,
                'attribute' => 'WISPr-Bandwidth-Max-Up',
                'op' => '=',
                'value' => $this->convertSpeedToBytes($this->package->upload_speed),
            ]);
        }

        // Add session timeout (daily limit)
        Radreply::create([
            'username' => $this->username,
            'attribute' => 'Session-Timeout',
            'op' => '=',
            'value' => '86400', // 24 hours
        ]);
    }

    /**
     * Remove RADIUS entries
     */
    protected function removeRadiusEntries()
    {
        Radcheck::where('username', $this->username)->delete();
        Radreply::where('username', $this->username)->delete();
    }

    /**
     * Convert speed string to bytes (e.g., "10M" to 10485760)
     */
    protected function convertSpeedToBytes($speed): int
    {
        $speed = strtoupper(trim($speed));
        $unit = substr($speed, -1);
        $value = (int) substr($speed, 0, -1);

        return match($unit) {
            'K' => $value * 1024,
            'M' => $value * 1024 * 1024,
            'G' => $value * 1024 * 1024 * 1024,
            default => $value,
        };
    }

    /**
     * Get current online status
     */
    public function isOnline(): bool
    {
        return $this->sessions()
            ->whereNull('acctstoptime')
            ->exists();
    }

    /**
     * Get total data usage (in MB)
     */
    public function getTotalDataUsage(): float
    {
        $total = $this->sessions()
            ->selectRaw('SUM(acctinputoctets + acctoutputoctets) as total')
            ->value('total');

        return $total ? round($total / (1024 * 1024), 2) : 0;
    }
}
