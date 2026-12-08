<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Order extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_phone',
        'pos_customer_id',
        'delivery_address',
        'dinner_address',
        'total_amount',
        'user_id',
        'total_price',
        'status',
        'channel',
        'order_mode',
        'address',
        'payment_method',
        'payment_status',
        'payment_reference',
        'bank_receipt_url',
        'is_subscription',
        'subscription_beverage',
        'renewed_from_order_id',
        'renewed_to_order_id',
        'auto_renew',
        'renewed_at',
        'paused_days_count',
        'paused_credit_amount',
        'paused_dates',
        'coupon_code',
        'discount_amount',
        'driver_id',
        'proof_photo_path',
        'pod_notes',
        'recipient_name',
    ];

    protected $appends = [
        'proof_photo_url',
        'order_mode_label',
        'channel_label',
    ];

    public function getProofPhotoUrlAttribute(): ?string
    {
        if (!$this->proof_photo_path) {
            return null;
        }
        if (str_starts_with($this->proof_photo_path, 'http://') || str_starts_with($this->proof_photo_path, 'https://')) {
            return $this->proof_photo_path;
        }
        return asset('storage/' . ltrim($this->proof_photo_path, '/'));
    }

    protected $casts = [
        'total_price' => 'float',
        'total_amount' => 'float',
        'discount_amount' => 'float',
        'is_subscription' => 'boolean',
        'auto_renew' => 'boolean',
        'renewed_at' => 'datetime',
        'paused_days_count' => 'integer',
        'paused_credit_amount' => 'float',
        'paused_dates' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . strtoupper(uniqid());
            }
            if (empty($order->customer_name) && $order->user) {
                $order->customer_name = $order->user->name;
            }
            if (empty($order->customer_phone) && $order->user) {
                $order->customer_phone = $order->user->phone ?? '';
            }
            if (empty($order->delivery_address)) {
                $order->delivery_address = $order->address ?? '';
            }
            if (empty($order->total_amount)) {
                $order->total_amount = $order->total_price ?? 0.0;
            }
            if (empty($order->address)) {
                $order->address = $order->delivery_address ?? '';
            }
            if (empty($order->total_price)) {
                $order->total_price = $order->total_amount ?? 0.0;
            }
            // Generate unique lifetime payment reference if not set
            if (empty($order->payment_reference)) {
                $userId = $order->user_id ?? 1;
                $order->payment_reference = self::generateReference($userId);
            }
            // If card payment, mark subscription and verified
            if ($order->payment_method === 'Visa / Mastercard' || $order->payment_method === 'Card') {
                $order->is_subscription = true;
                $order->payment_status = 'paid';
            } elseif (empty($order->payment_status)) {
                $order->payment_status = 'pending_verification';
            }
        });
    }

    public static function generateReference(int $userId): string
    {
        $shortHash = strtoupper(substr(hash('sha256', uniqid((string)$userId, true)), 0, 6));
        return "REF-U{$userId}-{$shortHash}";
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function posCustomer()
    {
        return $this->belongsTo(PosCustomer::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderItems()
    {
        return $this->items();
    }

    public function renewedFrom()
    {
        return $this->belongsTo(Order::class, 'renewed_from_order_id');
    }

    public function renewedTo()
    {
        return $this->belongsTo(Order::class, 'renewed_to_order_id');
    }

    /**
     * Get the subscription beverage (e.g. for Monthly Plan Lunches).
     * Defaults to Coca Cola for active subscriptions if not explicitly customized.
     */
    public function getSubscriptionBeverageAttribute($value): ?string
    {
        if (!empty($value)) {
            return $value;
        }

        if ($this->is_subscription) {
            return 'Coca Cola';
        }

        return null;
    }

    /**
     * Order mode formatted label attribute.
     */
    public function getOrderModeLabelAttribute(): string
    {
        return match (strtolower($this->order_mode ?? 'delivery')) {
            'dine_in'  => 'Dine-In',
            'takeaway' => 'Take Away',
            default    => 'Delivery',
        };
    }

    /**
     * Channel formatted label attribute.
     */
    public function getChannelLabelAttribute(): string
    {
        return strtolower($this->channel ?? 'app') === 'pos' ? 'POS Counter' : 'Mobile App';
    }

    /**
     * Scopes for channel & mode filtering
     */
    public function scopePos($query)
    {
        return $query->where('channel', 'pos');
    }

    public function scopeApp($query)
    {
        return $query->where('channel', 'app');
    }

    public function scopeMode($query, string $mode)
    {
        if ($mode !== 'all' && !empty($mode)) {
            return $query->where('order_mode', strtolower($mode));
        }
        return $query;
    }
}
