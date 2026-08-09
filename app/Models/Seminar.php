<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;
    protected $guarded = [];
    protected function casts(): array { return ['start_date'=>'date','end_date'=>'date','registration_deadline'=>'date','is_external'=>'boolean']; }
    public function applications() { return $this->hasMany(SeminarApplication::class); }
    public function creator() { return $this->belongsTo(User::class,'created_by'); }
}
