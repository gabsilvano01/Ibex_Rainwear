<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending',
        'processing',
        'ready_to_ship',
        'awaiting_pickup',
        'shipped',
        'completed',
        'cancelled',
    ];

    public const STATUS_LABELS = [
        'pending' => 'Menunggu Pembayaran',
        'processing' => 'Pesanan Dibuat',
        'ready_to_ship' => 'Pengiriman Diatur',
        'awaiting_pickup' => 'Menunggu Diserahkan ke Kurir',
        'shipped' => 'Sedang Dikirim',
        'completed' => 'Pesanan Selesai',
        'cancelled' => 'Pesanan Dibatalkan',
    ];

    protected $fillable = [
        'user_id',
        'agent_id',
        'order_number',
        'total_amount',
        'discount_amount',
        'shipping_cost',
        'is_free_shipping',
        'grand_total',
        'payment_method',
        'payment_status',
        'status',
        'shipping_address',
        'courier',
        'tracking_number',
        'paid_at',
        'shipped_at',
        'delivered_at',
        'payment_type',
        'snap_token',
        'midtrans_transaction_id',
        'payment_expires_at',
    ];

    protected $casts = [
        'payment_expires_at' => 'datetime',
        'stock_restored_at' => 'datetime',
        'is_free_shipping' => 'boolean',
        'agent_stock_transferred_at' => 'datetime',
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateOrderNumber($sku = null): string
    {
        $sku = $sku ? strtoupper(trim($sku)) : 'IBEX';
        $date = now()->format('dmY');

        $countToday = self::whereDate(
            'created_at',
            now()->toDateString()
        )->count();

        return $sku . $date . str_pad(
            $countToday + 1,
            3,
            '0',
            STR_PAD_LEFT
        );
    }

    public function getFirstProductSku()
    {
        $item = $this->items()->with('product')->first();

        return $item && $item->product
            ? ($item->product->sku ?? null)
            : null;
    }

    public function getSubtotal(): float
    {
        return (float) ($this->total_amount ?? 0);
    }

    public function getDiscount(): float
    {
        return (float) ($this->discount_amount ?? 0);
    }

    public function getShippingCost(): float
    {
        return $this->is_free_shipping
            ? 0
            : (float) ($this->shipping_cost ?? 0);
    }

    public function getGrandTotal(): float
    {
        if (!is_null($this->grand_total)) {
            return (float) $this->grand_total;
        }

        return max(
            0,
            $this->getSubtotal()
                - $this->getDiscount()
                + $this->getShippingCost()
        );
    }

    public function getStatusLabel(): string
    {
        return self::STATUS_LABELS[$this->status]
            ?? ucfirst((string) $this->status);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    public function isReadyToShip(): bool
    {
        return $this->status === 'ready_to_ship';
    }

    public function isAwaitingPickup(): bool
    {
        return $this->status === 'awaiting_pickup';
    }

    public function isShipped(): bool
    {
        return $this->status === 'shipped';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isPaymentPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    public function isPaymentFailed(): bool
    {
        return $this->payment_status === 'failed';
    }

    public function hasTrackingNumber(): bool
    {
        return !empty($this->tracking_number);
    }

    public function hasShipped(): bool
    {
        return !is_null($this->shipped_at);
    }

    public function hasDelivered(): bool
    {
        return !is_null($this->delivered_at);
    }

    public function canBeConfirmedByCustomer(): bool
    {
        return $this->status === 'shipped'
            && $this->payment_status === 'paid';
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeShipped($query)
    {
        return $query->where('status', 'shipped');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeAgentOrders($query, $agentId)
    {
        return $query->where('agent_id', $agentId);
    }

    public function followUp(): HasMany
    {
        return $this->hasMany(OrderFollowUp::class);
    }
}
