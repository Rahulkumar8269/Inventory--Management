<?php

namespace App\Models;

use App\Models\ItemName;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $table = 'stocks';

    protected $fillable = [
        // 'item_code',
        'item_id',
        'size_id',
        'sunil_steel',
        'sunil_sponge',
        'reserved_qty',
        'length',
    ];

    public $timestamps = true;


    // 🟦 Relation to ItemName
    public function itemName()
    {
        return $this->belongsTo(ItemName::class, 'item_id');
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
    // 🟦 Relation to users  
    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
