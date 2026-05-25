<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $table = 'warehouses';

    protected $fillable = [
        'prefix',
        'name',
        'gst',
        'pan',
        'tan',       
        'address',
        'pincode',
        'state',
        'city',
    ];

    public $timestamps = true;
}
