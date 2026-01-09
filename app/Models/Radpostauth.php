<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Radpostauth extends Model
{
    use HasFactory;

    protected $table = 'radpostauth';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'pass',
        'reply',
        'authdate',
        'nasipaddress',
    ];

    protected $casts = [
        'authdate' => 'datetime',
    ];

    /**
     * Scope for successful authentications
     */
    public function scopeAccepted($query)
    {
        return $query->where('reply', 'Access-Accept');
    }

    /**
     * Scope for failed authentications
     */
    public function scopeRejected($query)
    {
        return $query->where('reply', 'Access-Reject');
    }

    /**
     * Scope for today
     */
    public function scopeToday($query)
    {
        return $query->whereDate('authdate', today());
    }
}
