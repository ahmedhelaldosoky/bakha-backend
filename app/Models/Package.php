<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'description_ar',
        'description_en',
        'price',
        'duration_days',
        'download_speed',
        'upload_speed',
        'data_limit',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'data_limit' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get subscribers with this package
     */
    public function subscribers()
    {
        return $this->hasMany(Subscriber::class);
    }

    /**
     * Get package name by locale
     */
    public function getName($locale = 'ar')
    {
        return $locale === 'en' ? $this->name_en : $this->name_ar;
    }

    /**
     * Get package description by locale
     */
    public function getDescription($locale = 'ar')
    {
        return $locale === 'en' ? $this->description_en : $this->description_ar;
    }

    /**
     * Check if package has data limit
     */
    public function hasDataLimit(): bool
    {
        return $this->data_limit !== null;
    }

    /**
     * Get formatted data limit
     */
    public function getFormattedDataLimit(): string
    {
        if (!$this->hasDataLimit()) {
            return 'Unlimited';
        }

        $gb = $this->data_limit / 1024;
        return $gb >= 1 ? round($gb, 2) . ' GB' : $this->data_limit . ' MB';
    }
}
