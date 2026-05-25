<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAttachment extends Model
{
    protected $table = 'payment_attachments'; // Use your actual table name here

    protected $fillable = [
        'payment_id',
        'file_path',
        'file_name',
        'atch_remarks'
    ];

    public $timestamps = true; // Enable timestamps if needed
}
