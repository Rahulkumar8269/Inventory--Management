<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dispatch extends Model
{
    protected $table = 'dispatches';

    protected $fillable = [
        'sauda_id',
        'party_id',
        'customer_id',
        'warehouse_id',

        'dispatch_number',
        'created_by',
        // 'time',
        'date',
        'remark',
        'bill_to',
        'dispatch_for',

        'broker',
        'transporter_name',
        'vehicle',
        'driver_name',
        'eway_bill',
        'transport_remark',

        'invoice_name',
        'invoice_address',
        'invoice_state',
        'invoice_city',
        'invoice_pincode',

        'delivery_name',
        'delivery_address',
        'delivery_state',
        'delivery_city',
        'delivery_pincode',

        'total__dis_quantity',
        'dis_remaining_quantity',
        'total_amount',


        'insurance_on_sale',
        'round_total_amount',

        'gst_type',
        'percent',
        'i_gst',
        's_gst',
        'c_gst',
        'grand_total_amount',

        'status',
    ];


    public $timestamps = true;

    protected $casts = [
        'sauda_id' => 'array',
    ];

    /**
     * Relationship with Customer
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }


    /**
     * Relationship with Warehouse
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    /**
     * Relationship with Creator (User)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship with Items
     */
    public function items(): HasMany
    {
        return $this->hasMany(DispatchItem::class, 'dispatch_id');
    }

    public function invoice()
    {
        return $this->hasMany(Invoice::class, 'dispatch_id');
    }

    public function broker()
    {
        return $this->belongsTo(Customer::class, 'party_id');
    }
    public function party()
    {
        return $this->belongsTo(Customer::class, 'party_id');
    }

    public function consignee()
    {
        return $this->belongsTo(Customer::class, 'invoice_name');
    }
}
