<?php

namespace Database\Seeders;

use App\Models\Coffee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoffeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Coffee::create([
            'cname'=>'AMERICANO',
            'price'=>10000,
            'category'=>'Coffee'
        ]);
        Coffee::create([
            'cname'=>'CAPPUCINO',
            'price'=>10000,
            'category'=>'Coffee'
        ]);
        Coffee::create([
            'cname'=>'LATTE',
            'price'=>10000,
            'category'=>'Coffee'
        ]);
        Coffee::create([
            'cname'=>'PALM SUGAR LATTE',
            'price'=>10000,
            'category'=>'Coffee'
        ]);
        Coffee::create([
            'cname'=>'VANILLA LATTE',
            'price'=>10000,
            'category'=>'Coffee'
        ]);
        Coffee::create([
            'cname'=>'HAZELNUT LATTE',
            'price'=>10000,
            'category'=>'Coffee'
        ]);
        Coffee::create([
            'cname'=>'CARAMEL LATTE',
            'price'=>10000,
            'category'=>'Coffee'
        ]);
        Coffee::create([
            'cname'=>'MATCHA LATTE',
            'price'=>10000,
            'category'=>'Coffee'
        ]);
        Coffee::create([
            'cname'=>'MOCHA LATTE',
            'price'=>10000,
            'category'=>'Coffee'
        ]);
        Coffee::create([
            'cname'=>'MATCHA',
            'price'=>10000,
            'category'=>'Non-Coffee'
        ]);
        Coffee::create([
            'cname'=>'CHOCOLATE',
            'price'=>10000,
            'category'=>'Non-Coffee'
        ]);
    }
}
