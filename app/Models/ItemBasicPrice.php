<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemBasicPrice extends Model
{
    protected $table = 'item_basic_prices';

    protected $fillable = [
        'user_id',
        'item_name_id',
        'old_price',
        'new_price',
        'group',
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
        return $this->belongsTo(ItemName::class, 'item_name_id','id')->withTrashed();
    }
}
