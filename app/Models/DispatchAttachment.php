<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DispatchAttachment extends Model
{
    protected $table = 'dispatch_attachments'; // Use your actual table name here

    protected $fillable = [
        'dispatch_id',
        'file_path',
        'file_name',
        'atch_remarks'
    ];

    public $timestamps = true; // Enable timestamps if needed
}
