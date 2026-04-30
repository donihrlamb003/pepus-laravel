<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\book;

class bookseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // seeder = manual database
        book::create([
            'title' => 'Shingeki No Kyojin',
            'author' => 'Hajime Isayama',
            'publisher' => 'Kodansha',
            'genre' => 'Action',
        ]);
        book::create([
            'title' => 'My Hero Academia',
            'author' => 'Kohei Horikoshi',
            'publisher' => 'Shueisha',
            'genre' => 'Action',
        ]);
        book::create([
            'title' => 'Jojo Bizzare Adventure',
            'author' => 'Hirohiko Araki',
            'publisher' => 'Shueisha',
            'genre' => 'Action',
        ]);
    }
}
