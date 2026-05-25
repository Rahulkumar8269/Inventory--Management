<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaudaUpdatedReason extends Model
{
    protected $table = 'sauda_updated_reasons';

    protected $fillable = [
        'sauda_id',
        'user_id',

        'date',
        'reason_remark',
    ];

    public $timestamps = true;

    /**
     * Relationship with Sales Order
     */
    public function sauda(): BelongsTo
    {
        return $this->belongsTo(Sauda::class, 'sauda_id');
    }

    /**
     * Relationship with Sales Order
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
