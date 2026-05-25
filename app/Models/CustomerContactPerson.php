<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerContactPerson extends Model
{
    use HasFactory;
    protected $table = 'customer_contact_persons'; // ✅ Fix table name
    protected $fillable = [
        'customer_id',
        'contact_name',
        'contact_department',
        'contact_mobile',
        'contact_email',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
