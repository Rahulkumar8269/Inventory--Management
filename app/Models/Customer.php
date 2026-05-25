<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $table = 'customers';

    protected $fillable = [
        'name',
        'type',
        'code',
        'company_name',
        'phone',
        'phone__2',
        'phone__3',
        'email',
        'gst_no',
        'pan_no',
        'tan_no',
        'invoice_address',
        'invoice_city',
        'invoice_state',
        'invoice_pincode',
        'delivery_address',
        'delivery_city',
        'delivery_state',
        'delivery_pincode',
        'status',
        'bank_name',
        'branch_name',
        'account_holder',
        'ifsc_code',
        'account_number'
    ];

    protected $casts = [
        'type' => 'array',
    ];



    public function sauda()
    {
        return $this->hasmany(Sauda::class, 'customer_id');
    }

    public function dispatch()
    {
        return $this->hasmany(Dispatch::class, 'customer_id');
    }

    public function contactPersons()
    {
        return $this->hasmany(CustomerContactPerson::class, 'customer_id');
    }
}
