<?php
namespace App\Http\Controllers\Admin;
use App\Models\Gallery;use Illuminate\Http\Request;
class GalleryController extends ResourceController {
 public function index(){return view('admin.content.index',['items'=>Gallery::latest()->get(),'heading'=>'Galeri','create'=>route('admin.galleries.create'),'editRoute'=>'admin.galleries.edit','deleteRoute'=>'admin.galleries.destroy','field'=>'title']);}
 public function create(){return view('admin.content.form',['item'=>new Gallery,'heading'=>'Galeri','action'=>route('admin.galleries.store'),'method'=>'POST','type'=>'gallery']);}
 public function store(Request $r){$d=$r->validate(['title'=>'required|string|max:180','description'=>'nullable|string','image'=>'required|image|mimes:jpg,jpeg,png,webp|max:2048']);$this->saveImage($r,$d);Gallery::create($d);return redirect()->route('admin.galleries.index')->with('success','Foto galeri ditambahkan.');}
 public function edit(Gallery $gallery){return view('admin.content.form',['item'=>$gallery,'heading'=>'Galeri','action'=>route('admin.galleries.update',$gallery),'method'=>'PUT','type'=>'gallery']);}
 public function update(Request $r,Gallery $gallery){$d=$r->validate(['title'=>'required|string|max:180','description'=>'nullable|string','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);$this->saveImage($r,$d,'image',$gallery->image);$gallery->update($d);return redirect()->route('admin.galleries.index')->with('success','Galeri diperbarui.');}
 public function destroy(Gallery $gallery){$this->removeImage($gallery->image);$gallery->delete();return back()->with('success','Foto galeri dihapus.');}
}
