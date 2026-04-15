<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        DB::table('users')->insert([
            [
                'name' => 'Admin Wikrama',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Hanjin Staff',
                'email' => 'staff@gmail.com',
                'password' => Hash::make('staff123'),
                'role' => 'operator',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Soobin',
                'email' => 'soobin@gmail.com',
                'password' => Hash::make('soobin123'),
                'role' => 'operator',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // Categories
        DB::table('categories')->insert([
            [
                'name' => 
                'Elektronik',
                'division_pj' => 'Tata Usaha',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Alat Dapur',
                'division_pj' => 'Sarana',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Alat Tulis',
                'division_pj' => 'Sarjpras',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // Items
        DB::table('items')->insert([
            [
                'category_id' => 2,
                'name' => 'Piring',
                'total' => 100,
                'repair' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_id' => 1,
                'name' => 'Komputer',
                'total' => 130,
                'repair' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_id' => 1,
                'name' => 'Laptop',
                'total' => 110,
                'repair' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_id' => 3,
                'name' => 'Gelas',
                'total' => 80,
                'repair' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // Lendings
        DB::table('lendings')->insert([
            [
                'item_id' => 2, 
                'total' => 23, 
                'borrower_name' => 'Pak Acep', 
                'notes' => 'Untuk ulangan', 
                'date' => '2023-01-14', 'return_date' => null,         
                'edited_by' => 2, 
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'item_id' => 3, 
                'total' => 15, 
                'borrower_name' => 'Pak Acep', 
                'notes' => 'Untuk ulangan', 
                'date' => '2023-01-14', 
                'return_date' => '2023-01-25', 
                'edited_by' => 2, 
                'created_at' => now(), 
                'updated_at' => now()
            ],
        ]);
    }
}
