<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Party extends Model
{
    use SoftDeletes;

    protected $table = 'parties';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'gst_no',
        'pan_no',
        'invoice_address',
        'invoice_city',
        'invoice_state',
        'invoice_pincode',
    ];


    public function contactPersons()
    {
        return $this->hasmany(PartyContactPerson::class, 'party_id');
    }
}
