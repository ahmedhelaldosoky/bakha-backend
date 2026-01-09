<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpPool extends Model
{
    use HasFactory;

    protected $fillable = [
        'pool_name',
        'ip_address',
        'subnet_mask',
        'gateway',
        'nas_id',
        'status',
        'subscriber_id',
        'assigned_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
    ];

    /**
     * Get the NAS
     */
    public function nas()
    {
        return $this->belongsTo(Nas::class);
    }

    /**
     * Get the subscriber
     */
    public function subscriber()
    {
        return $this->belongsTo(Subscriber::class);
    }

    /**
     * Check if IP is available
     */
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    /**
     * Assign IP to subscriber
     */
    public function assignTo(Subscriber $subscriber)
    {
        $this->update([
            'status' => 'assigned',
            'subscriber_id' => $subscriber->id,
            'assigned_at' => now(),
        ]);
    }

    /**
     * Release IP
     */
    public function release()
    {
        $this->update([
            'status' => 'available',
            'subscriber_id' => null,
            'assigned_at' => null,
        ]);
    }

    /**
     * Scope to get available IPs
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Scope to get assigned IPs
     */
    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }
}
