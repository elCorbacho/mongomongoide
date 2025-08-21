<?php

namespace Database\Seeders;

// ...existing code...
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AnimeSeeder::class);
        }
    }


