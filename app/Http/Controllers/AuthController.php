<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth;
class AuthController extends Controller { public function create(){return view('auth.login');} public function store(Request $r){$d=$r->validate(['email'=>['required','email'],'password'=>['required']]);if(Auth::attempt(['email'=>$d['email'],'password'=>$d['password'],'is_active'=>true],$r->boolean('remember'))){$r->session()->regenerate();return redirect()->intended(route('dashboard'));}return back()->withErrors(['email'=>'The supplied credentials are invalid or this account is inactive.'])->onlyInput('email');} public function destroy(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('login');} }
