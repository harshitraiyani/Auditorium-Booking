<?php

namespace Database\Seeders;

use App\Models\Auditorium;
use App\Models\EventType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin login: admin@example.com / admin123
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('admin123')]
        );

        foreach (['Seminar', 'Conference', 'Cultural Program', 'Annual Function', 'Wedding'] as $name) {
            EventType::firstOrCreate(['name' => $name]);
        }

        Auditorium::firstOrCreate(
            ['name' => 'Main Auditorium'],
            ['capacity' => 500, 'location' => 'Ground Floor', 'price_per_hour' => 2000]
        );
        Auditorium::firstOrCreate(
            ['name' => 'Mini Auditorium'],
            ['capacity' => 150, 'location' => 'First Floor', 'price_per_hour' => 800]
        );
    }
}
