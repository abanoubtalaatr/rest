<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\RestaurantSetting;
use App\Models\User;
use App\Models\WorkingHour;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        RestaurantSetting::query()->create([
            'name' => 'مطعم النخبة',
            'address' => '123 شارع المطاعم، القاهرة، مصر',
            'phones' => ['+201000000001', '+201000000002'],
            'social_links' => [
                'facebook' => 'https://facebook.com/restaurant',
                'instagram' => 'https://instagram.com/restaurant',
                'whatsapp' => 'https://wa.me/201000000001',
            ],
            'max_guests_per_hour' => 20,
        ]);

        foreach (range(0, 6) as $day) {
            WorkingHour::query()->create([
                'day_of_week' => $day,
                'open_time' => in_array($day, [5]) ? null : '12:00:00',
                'close_time' => in_array($day, [5]) ? null : '23:00:00',
                'is_closed' => $day === 5,
            ]);
        }

        MenuItem::query()->insert([
            [
                'name' => 'كباب مشكل',
                'description' => 'تشكيلة لحوم مشوية مع أرز وسلطة',
                'price' => 185.00,
                'category' => 'أطباق رئيسية',
                'is_available' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'شوربة عدس',
                'description' => 'شوربة عدس تقليدية مع ليمون',
                'price' => 35.00,
                'category' => 'مقبلات',
                'is_available' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'كنافة نابلسية',
                'description' => 'حلو شرقي ساخن مع قشطة',
                'price' => 65.00,
                'category' => 'حلويات',
                'is_available' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        User::query()->updateOrCreate(
            ['email' => 'admin@restaurant.test'],
            [
                'name' => 'مدير المطعم',
                'password' => 'password',
            ],
        );
    }
}
