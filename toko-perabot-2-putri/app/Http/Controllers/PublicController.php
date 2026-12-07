<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;

class PublicController extends Controller {
 public function home(){return view('public.home',[
    'products'=>Product::latest()->take(8)->get(),
    'articles'=>Article::latest()->take(3)->get(),
    'profile'=>CompanyProfile::first(),
    'galleries'=>Gallery::latest()->take(6)->get()]);}
 public function products(){return view('public.products',[
    'products'=>Product::latest()->paginate(12)]);}
 public function product(Product $product){return view('public.product',compact('product'));}
 public function articles(){return view('public.articles',[
    'articles'=>Article::latest()->paginate(10)]);}
 public function about(){return view('public.about',[
    'profile'=>CompanyProfile::first()]);}
}
