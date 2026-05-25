<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceAttachment extends Model
{
    protected $table = 'invoice_attachments'; // Use your actual table name here

    protected $fillable = [
        'invoice_id',
        'file_path',
        'file_name',
        'atch_remarks'
    ];

    public $timestamps = true; // Enable timestamps if needed
}
