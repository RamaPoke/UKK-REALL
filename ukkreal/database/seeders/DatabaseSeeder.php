<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeders disabled - manual data entry only
        // $this->call([
        //     UserSeeder::class,
        //     LokasiSeeder::class,
        //     SaranaSeeder::class,
        //     PetugasSeeder::class,
        //     TemporaryItemSeeder::class,
        // ]);
    }
}
