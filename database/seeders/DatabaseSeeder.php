<?php

// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Customer;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        Product::create(['name'=>'Nasi Goreng','category'=>'Makanan','price'=>15000,'stock'=>20,'discount'=>0]);
        Product::create(['name'=>'Es Teh Manis','category'=>'Minuman','price'=>5000,'stock'=>30,'discount'=>0]);
        Product::create(['name'=>'Keripik Singkong','category'=>'Snack','price'=>8000,'stock'=>15,'discount'=>10]);

        Customer::create(['name'=>'Budi','phone'=>'0812345678','address'=>'Jalan Mawar']);
        Customer::create(['name'=>'Siti','phone'=>'0898765432','address'=>'Jalan Melati']);
    }
}
