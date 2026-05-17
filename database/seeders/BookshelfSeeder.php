<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB as FacadesDB;

class BookshelfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FacadesDB::table('bookshelf')->insert([
            [
                'code' => 'A1',
                'name' => 'Programming'
            ]
        ]);
    }
}