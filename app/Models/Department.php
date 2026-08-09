<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $guarded = [];
    public function institute() { return $this->belongsTo(Institute::class); }
    public function users() { return $this->hasMany(User::class); }
}
