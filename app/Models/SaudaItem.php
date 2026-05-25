<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaudaItem extends Model
{
    protected $table = 'sauda_items';

    protected $fillable = [
        'sauda_id',

        'item_id',
        'size_id',
        'length',
        'group',
        'quantity',
        'remaining',
        'partial_dispatch',

        'sauda_item_payment_type',
        'sauda_item_other_payment_type',
        'basic_price',

        'loading_charge',
        'insurance',
        'commission',
        'over_billing',
        'other_charges',

        'rate',
        'price_mt',
        'negotiated_price',
        'final_price',
        'total_price',

        'status',

        'remark_item'
    ];

    public $timestamps = true;

    /**
     * Relationship with Sales Order
     */
    public function sauda(): BelongsTo
    {
        return $this->belongsTo(Sauda::class, 'sauda_id');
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
