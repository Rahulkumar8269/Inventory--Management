<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DispatchItem extends Model
{
    protected $table = 'dispatch_items';

    protected $fillable = [
        'dispatch_id',
        'warehouse_id',
        'sauda_id',

        'group',
        'sauda_date',
        'sauda_quantity',
        'status',
        'item_id',
        'size_id',
        'length',
        'sauda_item_quantity',
        'dis_quantity',
        'sauda_negotiate_price',
        'loading_charge',
        'insurance',
        'commission',
        'over_billing',
        'other_charges',
        'final_price',
        'total_price',
        'payment_type',
        'other_payment_type',
        'remark_item',
    ];

    public $timestamps = true;

    /**
     * Relationship with Sauda
     */
    public function sauda(): BelongsTo
    {
        return $this->belongsTo(Sauda::class, 'sauda_id');
    }
    /**
     * Relationship with dispatch
     */
    public function dispatch(): BelongsTo
    {
        return $this->belongsTo(Dispatch::class, 'dispatch_id');
    }

    /**
     * Relationship with Item
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(ItemName::class, 'item_id');  // Changed to match 'item_id'
    }

    /**
     * Relationship with Size
     */
    public function size(): BelongsTo
    {
        return $this->belongsTo(ItemSize::class, 'size_id');  // Changed to match 'size_id'
    }
}
