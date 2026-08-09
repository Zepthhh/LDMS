<?php namespace App\Http\Controllers;
use App\Models\User;use Illuminate\Http\Request;
class EmployeeHistoryController extends Controller{public function index(Request $r){$u=auth()->user();abort_unless(in_array($u->role,['hr','super_admin','admin']),403);$q=User::where('role','employee')->with(['department.institute','applications.seminar']);if($u->role==='admin')$q->where('department_id',$u->department_id);$q->when($r->search,fn($x,$s)=>$x->where(fn($z)=>$z->where('name','like',"%$s%")->orWhere('employee_id','like',"%$s%")));return view('history.index',['employees'=>$q->paginate(20)]);}}
