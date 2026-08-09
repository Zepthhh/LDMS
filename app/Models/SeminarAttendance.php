<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeminarAttendance extends Model
{
    protected $guarded = [];
    public function employee(){return $this->belongsTo(User::class,'employee_id');}
    public function seminar(){return $this->belongsTo(Seminar::class);}
}
