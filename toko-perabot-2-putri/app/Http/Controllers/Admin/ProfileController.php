<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\CompanyProfile;use Illuminate\Http\Request;use Illuminate\Support\Facades\Storage;
class ProfileController extends Controller {
 public function edit(){return view('admin.profile',['profile'=>CompanyProfile::first()??new CompanyProfile]);}
 public function update(Request $r){$d=$r->validate(['name'=>'required|string|max:150','tagline'=>'nullable|string|max:200','description'=>'required|string','address'=>'nullable|string','phone'=>'nullable|string|max:30','email'=>'nullable|email|max:150','logo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);$p=CompanyProfile::first()??new CompanyProfile;if($r->hasFile('logo')){if($p->logo)Storage::disk('public')->delete($p->logo);$d['logo']=$r->file('logo')->store('uploads','public');}$p->fill($d)->save();return back()->with('success','Profil toko berhasil disimpan.');}
}
