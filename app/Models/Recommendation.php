<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    protected $guarded = [];
    public function application(){return $this->belongsTo(SeminarApplication::class,'seminar_application_id');}
}
