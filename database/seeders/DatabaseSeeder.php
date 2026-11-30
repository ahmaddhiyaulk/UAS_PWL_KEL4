<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo (password: password)
        User::create(['name' => 'Admin Toko', 'email' => 'admin@toko.test', 'password' => 'password', 'role' => 'admin', 'phone' => '081200000001']);
        User::create(['name' => 'Dhiya Kasir', 'email' => 'kasir@toko.test', 'password' => 'password', 'role' => 'kasir', 'phone' => '081200000002']);
        User::create(['name' => 'Resta Pembeli', 'email' => 'pembeli@toko.test', 'password' => 'password', 'role' => 'pembeli', 'phone' => '081200000003']);

        // Data kategori & buku sengaja dikosongkan; isi sendiri melalui menu Admin.
    }
}
