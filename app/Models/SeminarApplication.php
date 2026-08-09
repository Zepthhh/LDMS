<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeminarApplication extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['application_date' => 'date']; }
    public function seminar() { return $this->belongsTo(Seminar::class); }
    public function employee() { return $this->belongsTo(User::class,'employee_id'); }
    public function histories() { return $this->hasMany(ApplicationStatusHistory::class); }
    public function accomplishmentReport() { return $this->hasOne(AccomplishmentReport::class); }
    public function recommendation() { return $this->hasOne(Recommendation::class); }
}
