<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PdcForm extends Model
{
    protected $guarded = [];
    public function employee(){return $this->belongsTo(User::class,'employee_id');}
}
