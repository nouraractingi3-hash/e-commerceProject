<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'DISCOUNT10',
                'value' => 10.00,
                'discount' => 0.00,
                'starts_at' => now(),
                'expires_at' => now()->addDays(5),
                'is_active' => true,
            ],
            [
                'code' => 'DISCOUNT20',
                'value' => 20.00,
                'discount' => 0.00,
                'starts_at' => now(),
                'expires_at' => now()->addDays(8),
                'is_active' => true,
            ],
        ];
        foreach ($coupons as $coupon) {
            Coupon::create([
                'code' => $coupon['code'],
                'value' => $coupon['value'],
                'discount' => $coupon['discount'],
                'starts_at' => $coupon['starts_at'],
                'expires_at' => $coupon['expires_at'],
                'is_active' => $coupon['is_active'],
            ]);
        }
    }
}
