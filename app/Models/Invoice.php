<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'invoices';

    protected $fillable = [
        'customer_id',
        'dispatch_id',
        'status',

        // Invoice Details
        'invoice_number',
        'date',
        'quantity',
        'amount',
        'balance',
        'balance',
        'due_date',
        'payment_type',
        'other_payment_type',
        'term_day',
        'remark',

        // Invoice Address
        'invoice_name',
        'invoice_address',
        'invoice_state',
        'invoice_city',
        'invoice_pincode',

        // Additional Fields
        'party_name',
        'broker',
        'broker_name',

        //Status Change Fields
        'status_changed_date',
        'status_changed_remark',
    ];

    public $timestamps = true;

    // 🔹 Relations
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function dispatch()
    {
        return $this->belongsTo(Dispatch::class);
    }

    public function payment()
    {
        return $this->hasMany(Payment::class, 'invoice_id');
    }
}
