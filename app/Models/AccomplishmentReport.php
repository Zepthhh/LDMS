<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccomplishmentReport extends Model
{
    protected $guarded = [];
    public function employee(){return $this->belongsTo(User::class,'employee_id');}
    public function application(){return $this->belongsTo(SeminarApplication::class,'seminar_application_id');}
}
