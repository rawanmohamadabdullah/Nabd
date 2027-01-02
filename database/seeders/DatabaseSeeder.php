<?php

namespace Database\Seeders;

use App\Models\BloodBank;
use App\Models\City;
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
        $this->call([RolePermissionSeeder::class]);

        // بيانات أولية للاختبار
        $city = City::firstOrCreate(['name' => 'مدينة 1']);

        $bank = BloodBank::firstOrCreate(
            ['name' => 'بنك دم مستشفى المدينة'],
            [
                'city_id' => $city->id,
                'address' => 'الشارع الرئيسي',
                'phone' => '0110000000',
                'opens_at' => '08:00',
                'closes_at' => '16:00',
                'donors_per_slot' => 3,
            ],
        );

        User::where('email', 'staff@nabd.test')->update(['blood_bank_id' => $bank->id]);
    }
}
