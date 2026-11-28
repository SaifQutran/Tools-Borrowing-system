<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tool;
use App\Models\ToolType;

class PaginationTestSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure tool types exist
        $toolType = ToolType::first() ?? ToolType::create([
            'id' => 1,
            'name' => 'ميكروفون',
            'shortcut' => 'Mic'
        ]);

        // Seed 30 dummy tools if count < 25
        if (Tool::count() < 25) {
            for ($i = 1; $i <= 30; $i++) {
                Tool::create([
                    'name' => "أداة تجريبية $i",
                    'tool_type_id' => $toolType->id,
                    'code' => sprintf("TEST-%03d", $i),
                    'status' => 'available',
                    'attributes' => ['notes' => "أداة لاختبار الترقيم $i"],
                ]);
            }
        }

        // Seed 30 dummy users if count < 25
        if (User::count() < 25) {
            for ($i = 1; $i <= 30; $i++) {
                User::create([
                    'name' => "مستخدم تجريبي $i",
                    'email' => "testuser$i@example.com",
                    'password' => bcrypt('password'),
                    'role' => $i % 5 === 0 ? 'sub_admin' : ($i % 3 === 0 ? 'staff' : 'student'),
                    'phone' => sprintf("05999%05d", $i),
                    'academic_number' => "44100" . sprintf("%03d", $i),
                    'is_approved' => true,
                ]);
            }
        }
    }
}
