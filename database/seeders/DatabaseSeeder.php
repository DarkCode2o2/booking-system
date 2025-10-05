<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Doctor;
use App\Models\DoctorWorkDay;
use App\Models\DoctorWorkHour;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin::factory()->create();
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu'];

        Doctor::all()->each(function ($doctor) use ($days) {
            foreach ($days as $day) {
                $workDay = DoctorWorkDay::firstOrCreate([
                    'doctor_id' => $doctor->id,
                    'day_name' => $day,
                ]);
                $workHours = [
                    '08:00.AM.',
                    '09:00.AM.',
                    '10:00.AM.',
                    '12:00.PM.',
                    '1:00.PM.',
                    '2:00.PM.',
                    '3:00.PM.',
                    '4:00.PM.',
                    '5:00.PM.',
                    '6:00.PM.',
                    '7:00.PM.',
                    '9:00.PM.',
                    '10:00.PM.',
                    '11:00.PM.',
                ];
                // هنا نضيف ساعات افتراضية مثلاً 9-17
                foreach ($workHours as $hour) {
                    DoctorWorkHour::firstOrCreate([
                        'day_id' => $workDay->id,
                        'hour'   => $hour,
                    ]);
                }
            }
        });
    }
}
