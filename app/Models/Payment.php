<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments'; // Use your actual table name here

    protected $fillable = [
        'payment_number',
        'invoice_id',

        'status',

        // Payment Details
        'date',
        'amount',
        'payment_mode',
        'ref_no',
        'remark',
    ];

    public $timestamps = true;

    // 🔹 Relations

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
