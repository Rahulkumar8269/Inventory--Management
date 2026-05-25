<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartyContactPerson extends Model
{
    protected $table = 'party_contact_people'; // ✅ Fix table name

    protected $fillable = [
        'party_id',
        'contact_name',
        'contact_department',
        'contact_mobile',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
