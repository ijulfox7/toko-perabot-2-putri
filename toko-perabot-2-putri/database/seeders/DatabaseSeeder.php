<?php
namespace Database\Seeders;
use App\Models\User;use App\Models\CompanyProfile;use Illuminate\Database\Seeder;use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder { public function run():void {
 User::updateOrCreate(['email'=>'admin@perabot2putri.test'],['name'=>'Admin Toko','password'=>Hash::make('admin12345'),'role'=>'admin']);
 CompanyProfile::firstOrCreate(['name'=>'Toko Perabot 2 Putri'],['tagline'=>'Lengkapi kebutuhan rumah Anda','description'=>'Toko Perabot 2 Putri menyediakan berbagai perlengkapan rumah tangga dengan pilihan produk untuk kebutuhan sehari-hari.','address'=>'Isi alamat toko','phone'=>'Isi nomor telepon','email'=>'']);
}}
