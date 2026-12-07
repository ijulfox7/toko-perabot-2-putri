<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {

 public function index(){
    return Auth::check()?redirect()->
    route('admin.dashboard'):
    view('login');}
 public function actionLogin(Request $request){
  $data=$request->validate([
    'email'=>'required|email',
    'password'=>'required|string'
    ]);

  if(!Auth::attempt($data)){return back()->
  withInput($request->only('email'))->with(
    'error',
    'Email atau password salah.'
    );}

  $request->session()->regenerate();
  return redirect()->intended(route('admin.dashboard'));
 }
 public function logout(Request $request){

  Auth::logout();$request->session()->invalidate()
  ;$request->session()->regenerateToken();
  return redirect()->route('login')->with('success','Anda berhasil logout.');
 }
}
