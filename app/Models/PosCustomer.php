<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PosCustomer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'total_orders',
        'total_spent',
        'last_visit_at',
        'notes',
    ];

    protected $casts = [
        'total_orders' => 'integer',
        'total_spent' => 'float',
        'last_visit_at' => 'datetime',
    ];

    /**
     * Normalize Sri Lankan & general phone numbers for reliable deduplication.
     * Examples:
     *   "+94 74 194 5451" -> "0741945451"
     *   "94741945451"     -> "0741945451"
     *   "074-194 5451"    -> "0741945451"
     */
    public static function normalizePhone(?string $raw): ?string
    {
        $value = trim((string) $raw);
        if ($value === '' || strcasecmp($value, 'N/A') === 0) {
            return null;
        }

        $hasPlus = str_starts_with($value, '+');
        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if ($digits === '') {
            return null;
        }

        // Convert Sri Lankan country code (+94 / 94 + 9 local digits) to local 0XXXXXXXXX
        if (strlen($digits) === 11 && str_starts_with($digits, '94')) {
            return '0' . substr($digits, 2);
        }

        // Convert 9-digit local mobile/landline missing leading zero (e.g. 741945451 -> 0741945451)
        if (strlen($digits) === 9 && preg_match('/^[1-9]\d{8}$/', $digits)) {
            return '0' . $digits;
        }

        return ($hasPlus ? '+' : '') . $digits;
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'pos_customer_id');
    }
}
