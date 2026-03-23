<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\PickupRequest;
use App\Models\Point;
use App\Models\User;
use App\Models\Zone;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $zones = collect(['North Zone', 'South Zone', 'East Zone', 'West Zone'])
            ->map(fn ($name) => Zone::firstOrCreate(['name' => $name], ['description' => $name . ' operational area']));

        $admin = User::firstOrCreate(
            ['email' => 'admin@greencycle.org'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '0700000001',
                'address' => 'Admin Office, GreenCycle HQ',
                'zone_id' => $zones->first()->id,
            ]
        );

        $staff = User::firstOrCreate(
            ['email' => 'staff@greencycle.org'],
            [
                'name' => 'Staff User',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'phone' => '0700000002',
                'address' => 'Staff Office, GreenCycle Hub',
                'zone_id' => $zones->get(1)->id,
            ]
        );

        $residents = User::factory(10)->create()->each(function (User $user) use ($zones) {
            $user->update([
                'role' => 'resident',
                'phone' => '07' . rand(10000000, 99999999),
                'address' => fake()->address(),
                'zone_id' => $zones->random()->id,
            ]);
        });

        User::firstOrCreate(
            ['email' => 'resident@greencycle.org'],
            [
                'name' => 'Resident Demo',
                'password' => Hash::make('password123'),
                'role' => 'resident',
                'phone' => '0700000003',
                'address' => 'Resident Street 1',
                'zone_id' => $zones->get(2)->id,
            ]
        );

        $wasteTypes = ['Plastic', 'Paper', 'Metal', 'Glass', 'E-Waste'];

        foreach ($residents as $resident) {
            for ($i = 0; $i < rand(2, 6); $i++) {
                $status = collect(['pending', 'approved', 'collected'])->random();

                $pickup = PickupRequest::create([
                    'user_id' => $resident->id,
                    'waste_type' => $wasteTypes[array_rand($wasteTypes)],
                    'estimated_weight' => rand(2, 30),
                    'pickup_date' => now()->subDays(rand(0, 60))->toDateString(),
                    'status' => $status,
                    'staff_id' => in_array($status, ['approved', 'collected'], true) ? $staff->id : null,
                ]);

                if ($status === 'collected') {
                    Collection::create([
                        'pickup_request_id' => $pickup->id,
                        'staff_id' => $staff->id,
                        'collected_weight' => $pickup->estimated_weight,
                        'collected_at' => now()->subDays(rand(0, 50)),
                    ]);

                    Point::create([
                        'user_id' => $resident->id,
                        'pickup_request_id' => $pickup->id,
                        'points' => (int) round($pickup->estimated_weight * 10),
                        'description' => 'Recycling reward points',
                    ]);
                }
            }
        }
    }
}
