<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RollingProgram extends Model
{
    protected $table = 'rolling_programs';

    protected $fillable = [
        'created_by',
        'program_number',
        'date',
        'remark',
        'quantity',
        'status'
    ];

    public function items()
    {
        return $this->hasMany(RollingProgramItem::class, 'rolling_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
