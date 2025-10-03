<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Factories\UserFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $user=User::factory()->create([
            'name' => 'ahmed',
            'email' => 'ahmed@gmail.com',

        ]);
        Listing::factory(6)->create([
            'user_id' => $user->id
        ]);
        // Listing::create([
        //     'title' => 'Listing 1',
        //     'description' => 'Listing 1',
        //     'tags' => '',
        //     'company' => '',
        //     'location' => '',
        //     'email' => '',
        //     'website' => '',
        // ]);

        // Listing::create([
        //     'title' => 'Listing 2',
        //     'description' => 'Listing 2',
        //     'tags' => '',
        //     'company' => '',
        //     'location' => '',
        //     'email' => '',
        //     'website' => '',
        // ]);
    }
}
