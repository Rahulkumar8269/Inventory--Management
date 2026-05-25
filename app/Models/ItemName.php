<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemName extends Model
{
    use SoftDeletes;

    protected $table = 'item_names';

    protected $fillable = [
        'name',
        'price',
        'date',
        'item_group',
        'remark',
    ];

    public $timestamps = true;

    public function itemBasicPrices()
    {
        return $this->hasMany(ItemBasicPrice::class, 'item_name_id');
    }
    public function sizes()
    {
        return $this->hasMany(ItemSize::class, 'item_name_id', 'id');
    }

}
