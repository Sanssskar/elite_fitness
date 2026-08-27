<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $siteSetting = SiteSetting::query()->firstOrCreate(['id' => 1], [
            'address' => '123 Wellness Avenue, Dharan, Nepal',
            'days_label' => 'Monday – Saturday',
            'opening_time' => '06:00',
            'closing_time' => '20:00',
            'closed_note' => 'Sunday: Closed',
        ]);

        if ($siteSetting->phones()->count() === 0) {
            $siteSetting->phones()->create(['phone_number' => '+977 000-000000', 'sort_order' => 0]);
        }

        if ($siteSetting->emails()->count() === 0) {
            $siteSetting->emails()->create(['email' => 'hello@elitefitnessstudio.com', 'sort_order' => 0]);
        }

        if ($siteSetting->socials()->count() === 0) {
            $siteSetting->socials()->createMany([
                ['platform' => 'facebook', 'url' => 'https://facebook.com', 'sort_order' => 0],
                ['platform' => 'instagram', 'url' => 'https://instagram.com', 'sort_order' => 1],
                ['platform' => 'youtube', 'url' => 'https://youtube.com', 'sort_order' => 2],
            ]);
        }
    }
}
