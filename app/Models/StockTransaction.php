<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    protected $table = 'stock_transactions';

    protected $fillable = [
        'user_id',
        'warehouse_id',
        'customer_id',
        'refrence_id',
        'item_id',
        'size_id',
        'length',
        'quantity',
        'type',
        'operation',
        'remark',
    ];

    public $timestamps = true;

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function reference()
    {
        return $this->belongsTo(Dispatch::class, 'refrence_id');
    }

    public function item()
    {
        return $this->belongsTo(ItemName::class, 'item_id');
    }

    public function size()
    {
        return $this->belongsTo(ItemSize::class, 'size_id');
    }
}
