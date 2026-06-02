<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * WARNING: Do not run `php artisan db:seed` on production.
     * Create admin users manually with is_admin=1 and a strong password.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Skipping user seed in production. Create admin manually.');

            return;
        }

        if (!User::where('email', 'admin@sekarsari.com')->exists()) {
            User::factory()->create([
                'name' => 'Admin',
                'email' => 'admin@sekarsari.com',
                'password' => 'password',
                'is_admin' => true,
            ]);
        }

        $this->call(GallerySeeder::class);
    }
}
