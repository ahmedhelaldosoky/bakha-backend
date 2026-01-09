<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nas extends Model
{
    use HasFactory;

    protected $table = 'nas';

    protected $fillable = [
        'nasname',
        'shortname',
        'type',
        'ports',
        'secret',
        'server',
        'community',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get IP pools for this NAS
     */
    public function ipPools()
    {
        return $this->hasMany(IpPool::class);
    }

    /**
     * Get accounting sessions for this NAS
     */
    public function sessions()
    {
        return $this->hasMany(Radacct::class, 'nasipaddress', 'nasname');
    }
}
