<?php

namespace Database\Seeders;

use App\Models\Room;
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
        $admin = User::firstOrNew(['login' => 'Admin26']);
        $admin->forceFill([
            'name' => 'Администратор',
            'phone' => '+70000000000',
            'email' => 'admin@example.com',
            'password' => 'Demo20',
            'is_admin' => true,
        ])->save();

        foreach ([
            'Аудитория' => 'auditorium.jpg', 'Коворкинг' => 'coworking.jpg', 'Кинозал' => 'cinema.jpg',
                 ] as $name => $image) {
            Room::updateOrCreate(['name' => $name], ['image' => $image]);
        }
    }
}
