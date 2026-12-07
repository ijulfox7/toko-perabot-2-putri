<?php

namespace App\Http\Controllers\Admin;
use App\Models\Article;use Illuminate\Http\Request;

class ArticleController extends ResourceController {
 public function index(){return view('admin.content.index',[
    'items'=>Article::latest()->get(),
    'heading'=>'Artikel',
    'create'=>route('admin.articles.create'),
    'editRoute'=>'admin.articles.edit',
    'deleteRoute'=>'admin.articles.destroy',
    'field'=>'title'
    ]);}

 public function create(){return view('admin.content.form',[
    'item'=>new Article,'heading'=>'Artikel',
    'action'=>route('admin.articles.store'),
    'method'=>'POST',
    'type'=>'article'
    ]);}

 public function store(Request $r){$d=$r->validate([
    'title'=>'required|string|max:180',
    'content'=>'required|string',
    'published_at'=>'nullable|date',
    'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    $this->saveImage($r,$d);Article::create($d);
    return redirect()->route('admin.articles.index')->with
    ('success','Artikel ditambahkan.'
    );}

 public function edit(Article $article){return view('admin.content.form',[
    'item'=>$article,
    'heading'=>'Artikel',
    'action'=>route('admin.articles.update',$article),
    'method'=>'PUT','type'=>'article'
    ]);}
    
 public function update(Request $r,Article $article){$d=$r->validate([
    'title'=>'required|string|max:180',
    'content'=>'required|string',
    'published_at'=>'nullable|date',
    'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);$this->saveImage($r,$d,'image',$article->image);$article->update($d);return redirect()->route('admin.articles.index')->with('success','Artikel diperbarui.');}
 public function destroy(Article $article){$this->removeImage($article->image);$article->delete();return back()->with('success','Artikel dihapus.');}
}
