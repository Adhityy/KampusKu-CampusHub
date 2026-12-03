<?php

namespace Database\Seeders;

use App\Models\Event;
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
        foreach ([
            ['name' => 'Admin CampusHub', 'email' => 'admin@campushub.com', 'password' => 'admin123', 'role' => 'admin'],
            ['name' => 'Aditya Pratama', 'email' => 'student@campushub.com', 'password' => 'student123', 'role' => 'student'],
        ] as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                    'role' => $account['role'],
                ],
            );
        }

        foreach ([
            ['id' => 1, 'title' => 'AI & Machine Learning Summit 2026', 'category' => 'Technology', 'starts_at' => '2026-11-12 09:00:00', 'location' => 'Main Auditorium', 'capacity' => 150],
            ['id' => 2, 'title' => 'Cyber Security Capture The Flag', 'category' => 'Technology', 'starts_at' => '2026-11-15 10:00:00', 'location' => 'Lab Komputer D', 'capacity' => 80],
            ['id' => 3, 'title' => 'UI/UX Design for Tech Products', 'category' => 'Design', 'starts_at' => '2026-11-20 13:00:00', 'location' => 'Creative Studio', 'capacity' => 60],
            ['id' => 4, 'title' => 'Tech Startup Pitch Day', 'category' => 'Business', 'starts_at' => '2026-11-25 09:00:00', 'location' => 'Innovation Hall', 'capacity' => 200],
            ['id' => 5, 'title' => 'Web3 & Blockchain Workshop', 'category' => 'Technology', 'starts_at' => '2026-12-01 10:00:00', 'location' => 'Auditorium B', 'capacity' => 120],
            ['id' => 6, 'title' => 'IoT & Robotics Expo', 'category' => 'Technology', 'starts_at' => '2026-12-05 08:00:00', 'location' => 'Gedung Serbaguna', 'capacity' => 300],
        ] as $event) {
            Event::updateOrCreate(['id' => $event['id']], $event);
        }
    }
}
