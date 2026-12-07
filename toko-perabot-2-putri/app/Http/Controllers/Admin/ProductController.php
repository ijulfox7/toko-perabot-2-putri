<?php
namespace App\Http\Controllers\Admin;
use App\Models\Product;use Illuminate\Http\Request;use Barryvdh\DomPDF\Facade\Pdf;
class ProductController extends ResourceController {
 public function index(){return view('admin.products.index',['items'=>Product::latest()->get()]);}
 public function create(){return view('admin.products.form',['item'=>new Product,'action'=>route('admin.products.store'),'method'=>'POST']);}
 public function store(Request $r){$d=$r->validate(['name'=>'required|string|max:150','category'=>'required|string|max:100','price'=>'required|numeric|min:0','stock'=>'required|integer|min:0','description'=>'nullable|string','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);$this->saveImage($r,$d);Product::create($d);return redirect()->route('admin.products.index')->with('success','Produk berhasil ditambahkan.');}
 public function edit(Product $product){return view('admin.products.form',['item'=>$product,'action'=>route('admin.products.update',$product),'method'=>'PUT']);}
 public function update(Request $r,Product $product){$d=$r->validate(['name'=>'required|string|max:150','category'=>'required|string|max:100','price'=>'required|numeric|min:0','stock'=>'required|integer|min:0','description'=>'nullable|string','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);$this->saveImage($r,$d,'image',$product->image);$product->update($d);return redirect()->route('admin.products.index')->with('success','Produk berhasil diperbarui.');}
 public function destroy(Product $product){$this->removeImage($product->image);$product->delete();return back()->with('success','Produk berhasil dihapus.');}
 public function pdf(){return Pdf::loadView('admin.products.pdf',['items'=>Product::orderBy('name')->get()])->download('laporan-produk-toko-perabot-2-putri.pdf');}
}
