<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Radacct extends Model
{
    use HasFactory;

    protected $table = 'radacct';
    protected $primaryKey = 'radacctid';

    public $timestamps = false;

    protected $fillable = [
        'acctsessionid',
        'acctuniqueid',
        'username',
        'groupname',
        'realm',
        'nasipaddress',
        'nasportid',
        'nasporttype',
        'acctstarttime',
        'acctupdatetime',
        'acctstoptime',
        'acctinterval',
        'acctsessiontime',
        'acctauthentic',
        'connectinfo_start',
        'connectinfo_stop',
        'acctinputoctets',
        'acctoutputoctets',
        'calledstationid',
        'callingstationid',
        'acctterminatecause',
        'servicetype',
        'framedprotocol',
        'framedipaddress',
    ];

    protected $casts = [
        'acctstarttime' => 'datetime',
        'acctupdatetime' => 'datetime',
        'acctstoptime' => 'datetime',
    ];

    /**
     * Get the subscriber
     */
    public function subscriber()
    {
        return $this->belongsTo(Subscriber::class, 'username', 'username');
    }

    /**
     * Get the NAS
     */
    public function nas()
    {
        return $this->belongsTo(Nas::class, 'nasipaddress', 'nasname');
    }

    /**
     * Check if session is active
     */
    public function isActive(): bool
    {
        return is_null($this->acctstoptime);
    }

    /**
     * Get total data usage in MB
     */
    public function getTotalDataUsageMB(): float
    {
        $total = ($this->acctinputoctets ?? 0) + ($this->acctoutputoctets ?? 0);
        return round($total / (1024 * 1024), 2);
    }

    /**
     * Scope for active sessions
     */
    public function scopeActive($query)
    {
        return $query->whereNull('acctstoptime');
    }

    /**
     * Scope for sessions today
     */
    public function scopeToday($query)
    {
        return $query->whereDate('acctstarttime', today());
    }
}
