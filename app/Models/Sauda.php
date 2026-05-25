<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sauda extends Model
{
    protected $table = 'saudas';

    protected $fillable = [
        'customer_id',
        'created_by',

        'sauda_number',
        'date',
        'delivery_date',
        
        'contact_person',


        'payment_type',
        'other_payment_type',

        'remark',
        'status',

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


        'sauda_quantity',
        'remaining',
        'total_quantity',
        'total_basic_price',
        'total_rate',
        'total_price_mt',
        'grand_total_amount',

        'status_changed_date',
        'status_changed_remark',
    ];

    public $timestamps = true;



    /**
     * Relationship with Customer
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Relationship with Creator (User)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship with Creator (User)
     */
    public function groups()
    {
        return $this->hasMany(SaudaGroup::class, 'sauda_id');
    }
    public function items()
    {
        return $this->hasMany(SaudaItem::class, 'sauda_id');
    }

    public function dispatch_item()
    {
        return $this->hasMany(DispatchItem::class, 'sauda_id');
    }
}
