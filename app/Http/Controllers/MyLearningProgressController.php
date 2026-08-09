<?php namespace App\Http\Controllers;
use App\Models\SeminarApplication;
class MyLearningProgressController extends Controller{public function index(){$u=auth()->user();$applications=SeminarApplication::where('employee_id',$u->id)->with(['seminar','accomplishmentReport'])->get();return view('progress.mine',compact('applications'));}}
