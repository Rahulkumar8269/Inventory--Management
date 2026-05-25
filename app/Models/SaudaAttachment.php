<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaudaAttachment extends Model
{
    protected $table = 'sauda_attachments'; // Use your actual table name here

    protected $fillable = [
        'sauda_id',
        'file_path',
        'file_name',
        'atch_remarks'
    ];

    public $timestamps = true; // Enable timestamps if needed
}
