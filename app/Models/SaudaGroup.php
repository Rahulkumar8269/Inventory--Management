<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaudaGroup extends Model
{
    protected $table = 'sauda_groups';

    protected $fillable = [
        'sauda_id',

        'sauda_group',
        'sauda_basic_price',
        'agreed_basic_price',

        'sauda_remark',

    ];

    public $timestamps = true;

    /**
     * Relationship with Sales Order
     */
    public function sauda(): BelongsTo
    {
        return $this->belongsTo(Sauda::class, 'sauda_id');
    }
}
