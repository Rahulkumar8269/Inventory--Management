<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LengthMaster extends Model
{
    use SoftDeletes;
    
    protected $table = 'length_masters';

    protected $fillable = [
        'date',
        'length',
        'remark',
    ];

    public $timestamps = true;
}
