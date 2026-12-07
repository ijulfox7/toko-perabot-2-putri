<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends 
Migration { public function up():void {
 Schema::create('products',function(Blueprint $t){$t->id();$t->string('name');$t->string('category');$t->decimal('price',12,2);$t->unsignedInteger('stock')->default(0);$t->text('description')->nullable();$t->string('image')->nullable();$t->timestamps();});
 Schema::create('articles',function(Blueprint $t){$t->id();$t->string('title');$t->longText('content');$t->date('published_at')->nullable();$t->string('image')->nullable();$t->timestamps();});
 Schema::create('galleries',function(Blueprint $t){$t->id();$t->string('title');$t->text('description')->nullable();$t->string('image');$t->timestamps();});
 Schema::create('company_profiles',function(Blueprint $t){$t->id();$t->string('name');$t->string('tagline')->nullable();$t->longText('description');$t->text('address')->nullable();$t->string('phone',30)->nullable();$t->string('email')->nullable();$t->string('logo')->nullable();$t->timestamps();});
 } public function down():void {Schema::dropIfExists('company_profiles');Schema::dropIfExists('galleries');Schema::dropIfExists('articles');Schema::dropIfExists('products');}};
