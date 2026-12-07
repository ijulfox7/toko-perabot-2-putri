<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
abstract class ResourceController extends Controller {
 protected function saveImage(Request $request,array &$data,string $field='image',?string $old=null): void {
  if($request->hasFile($field)){
   if($old) Storage::disk('public')->delete($old);
   $data[$field]=$request->file($field)->store('uploads','public');
  }
 }
 protected function removeImage(?string $path): void {if($path) Storage::disk('public')->delete($path);}
}
