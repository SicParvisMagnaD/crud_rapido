<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'javier.vallarino@utp.ac.pa'],
            [
                'name' => 'Javier Vallarino',
                'password' => Hash::make('12345678'),
            ]
        );

        Product::firstOrCreate(
            ['description' => 'Laptop Lenovo ThinkPad T14'],
            ['price' => 899.99, 'stock' => 15]
        );
        Product::firstOrCreate(
            ['description' => 'Teclado Mecánico RGB'],
            ['price' => 65.50, 'stock' => 30]
        );
        Product::firstOrCreate(
            ['description' => 'Monitor IPS 24 Pulgadas Full HD'],
            ['price' => 175.00, 'stock' => 12]
        );
    }
}
