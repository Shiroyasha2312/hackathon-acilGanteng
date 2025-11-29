<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hapus seeder user karena tidak dipakai
        // User::factory(10)->create();

        // Jalankan seeder transaksi
        $this->call(TransactionSeeder::class);
    }
}
