<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemGroup extends Model
{
    use SoftDeletes;

    protected $table = 'item_groups';

    protected $fillable = [
        'item_name_id',
        'item_master_id',
        'name',
        'price',
        'rate',
        'remark',
    ];

    protected $casts = [
        'item_master_id' => 'array',
    ];

    public $timestamps = true;


    public function item_name()
    {
        return $this->belongsTo(ItemName::class, 'item_name_id');
    }
}
