<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    protected $table = 'stock_adjustments';

    protected $fillable = [
        'user_id',
        'warehouse_id',
        'item_name_id',
        'size_id',
        'length',
        'quantity',
        'date',
        'weight',
        'remark',
        'type',
        'status',
    ];

    public $timestamps = true;


    // 🟦 Relation to ItemName
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // 🟦 Relation to ItemName
    public function itemName()
    {
        return $this->belongsTo(ItemName::class, 'item_name_id');
    }

    // 🟦 Relation to ItemSize (assuming model name is ItemSize)
    public function size()
    {
        return $this->belongsTo(ItemSize::class, 'size_id');
    }

    // 🟦 Relation to Warehouse (assuming model name is Warehouse)
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
}
