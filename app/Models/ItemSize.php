<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemSize extends Model
{
    use SoftDeletes;

    protected $table = 'item_sizes';

    protected $fillable = [
        'item_name_id',
        'size',
        'weight',
        'price',
        'remark',
    ];

    public $timestamps = true;

    public function item_name()
    {
        return $this->belongsTo(ItemName::class, 'item_name_id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class, 'size_id');
    }
}
