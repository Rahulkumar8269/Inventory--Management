<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemBasicPriceStatus extends Model
{
    protected $table = 'item_basic_price_statuses';

    protected $fillable = [
        'user_id',
        'basic_price_id',
        'item_name_id',
        'old_price',
        'new_price',
        'status',
        'remark',
    ];


    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function itemName()
    {
        return $this->belongsTo(ItemName::class, 'item_name_id', 'id')->withTrashed();
    }
}
