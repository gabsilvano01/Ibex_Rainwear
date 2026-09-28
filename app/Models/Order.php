<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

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
        'tracking_number',

        'paid_at',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'is_free_shipping' => 'boolean',

        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',

        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];


    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }


    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }


    /*
    |--------------------------------------------------------------------------
    | ORDER NUMBER
    |--------------------------------------------------------------------------
    |
    | Format:
    |
    | SKU + Tanggal Transaksi + Urutan
    |
    | Contoh:
    | PCLMD08092026100
    |
    | PCLMD = SKU
    | 08092026 = tanggal transaksi
    | 100 = urutan transaksi
    |
    |--------------------------------------------------------------------------
    */

    public static function generateOrderNumber($sku = null)
    {
        /*
        |--------------------------------------------------------------------------
        | DEFAULT SKU
        |--------------------------------------------------------------------------
        */
        $sku = $sku
            ? strtoupper(trim($sku))
            : 'IBEX';


        /*
        |--------------------------------------------------------------------------
        | TANGGAL
        |--------------------------------------------------------------------------
        |
        | Format DDMMYYYY
        |
        */
        $date = now()->format('dmY');


        /*
        |--------------------------------------------------------------------------
        | HITUNG URUTAN ORDER HARI INI
        |--------------------------------------------------------------------------
        */
        $countToday = self::whereDate(
            'created_at',
            now()->toDateString()
        )->count();


        $sequence = $countToday + 1;


        /*
        |--------------------------------------------------------------------------
        | FORMAT URUTAN
        |--------------------------------------------------------------------------
        |
        | Contoh:
        |
        | 1   -> 001
        | 10  -> 010
        | 100 -> 100
        |
        */
        $sequence = str_pad(
            $sequence,
            3,
            '0',
            STR_PAD_LEFT
        );


        return $sku . $date . $sequence;
    }


    /*
    |--------------------------------------------------------------------------
    | GET FIRST PRODUCT SKU
    |--------------------------------------------------------------------------
    |
    | Mengambil SKU dari produk pertama dalam order.
    |
    |--------------------------------------------------------------------------
    */

    public function getFirstProductSku()
    {
        $item = $this->items()
            ->with('product')
            ->first();

        if (!$item || !$item->product) {
            return null;
        }

        return $item->product->sku ?? null;
    }


    /*
    |--------------------------------------------------------------------------
    | TOTAL HELPERS
    |--------------------------------------------------------------------------
    */

    public function getSubtotal()
    {
        return (float) (
            $this->total_amount ?? 0
        );
    }


    public function getDiscount()
    {
        return (float) (
            $this->discount_amount ?? 0
        );
    }


    public function getShippingCost()
    {
        if ($this->is_free_shipping) {
            return 0;
        }

        return (float) (
            $this->shipping_cost ?? 0
        );
    }


    public function getGrandTotal()
    {
        /*
        |--------------------------------------------------------------------------
        | Jika grand_total sudah tersimpan
        |--------------------------------------------------------------------------
        */
        if (!is_null($this->grand_total)) {
            return (float) $this->grand_total;
        }


        /*
        |--------------------------------------------------------------------------
        | Hitung otomatis sebagai fallback
        |--------------------------------------------------------------------------
        */
        return max(
            0,
            $this->getSubtotal()
            - $this->getDiscount()
            + $this->getShippingCost()
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS CHECK
    |--------------------------------------------------------------------------
    */

    public function isPending()
    {
        return $this->status === 'pending';
    }


    public function isProcessing()
    {
        return $this->status === 'processing';
    }


    public function isShipped()
    {
        return $this->status === 'shipped';
    }


    public function isCompleted()
    {
        return $this->status === 'completed';
    }


    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }


    /*
    |--------------------------------------------------------------------------
    | PAYMENT CHECK
    |--------------------------------------------------------------------------
    */

    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }


    public function isPaymentPending()
    {
        return $this->payment_status === 'pending';
    }


    public function isPaymentFailed()
    {
        return $this->payment_status === 'failed';
    }


    /*
    |--------------------------------------------------------------------------
    | SHIPPING CHECK
    |--------------------------------------------------------------------------
    */

    public function hasTrackingNumber()
    {
        return !empty($this->tracking_number);
    }


    public function hasShipped()
    {
        return !is_null($this->shipped_at);
    }


    public function hasDelivered()
    {
        return !is_null($this->delivered_at);
    }


    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopePending($query)
    {
        return $query->where(
            'status',
            'pending'
        );
    }


    public function scopeProcessing($query)
    {
        return $query->where(
            'status',
            'processing'
        );
    }


    public function scopeShipped($query)
    {
        return $query->where(
            'status',
            'shipped'
        );
    }


    public function scopeCompleted($query)
    {
        return $query->where(
            'status',
            'completed'
        );
    }


    public function scopeCancelled($query)
    {
        return $query->where(
            'status',
            'cancelled'
        );
    }


    public function scopePaid($query)
    {
        return $query->where(
            'payment_status',
            'paid'
        );
    }


    public function scopeAgentOrders(
        $query,
        $agentId
    ) {
        return $query->where(
            'agent_id',
            $agentId
        );
    }
}