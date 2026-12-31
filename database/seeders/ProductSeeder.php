<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'productname' => 'Noodles',
                'catid'       => 1,
                'price'       => 2.5,
                'quantity'    => 200,
            ],
            [
                'productname' => 'Pepsi',
                'catid'       => 2,
                'price'       => 1.25,
                'quantity'    => 100,
            ],
            [
                'productname' => 'Pizza',
                'catid'       => 3,
                'price'       => 12,
                'quantity'    => 300,
            ],
        ]);
    }
}