<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RollingProgramItem extends Model
{
    protected $table = 'rolling_program_items';

    protected $fillable = [
        'rolling_id',
        'item_id',
        'size_id',
        'length',
        'quantity',
        'remark_item',
        'status',
    ];

    public function rolling()
    {
        return $this->belongsTo(RollingProgram::class);
    }


    public function size()
    {
        return $this->belongsTo(ItemSize::class, 'size_id');
    }

    public function item()
    {
        return $this->belongsTo(ItemName::class, 'item_id');
    }
}
