<?php

namespace Database\Seeders;

use App\Enum\StatusOrderEnum;
use App\Models\Order;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void 
    {
        $orders = [
           [
                'user_id' => 1,
                'address_id' => 1,
                'coupon_id' => 1,
                'coupon_code' => 'DISCOUNT10',
                'subtotal' => 100.00,
                'discount_amount' => 10.00,
                'total' => 90.00,
                'status' => StatusOrderEnum::PENDING->value,
            ],
            [
                'user_id' => 2,
                'address_id' => 2,
                'coupon_id' => 1,
                'coupon_code' => 'DISCOUNT10',
                'subtotal' => 200.00,
                'discount_amount' => 10.00,
                'total' => 190.00,
                'status' => StatusOrderEnum::PROCESSING->value,
            ],
            [
                'user_id' => 3,
                'address_id' => 3,
                'coupon_id' => 2,
                'coupon_code' => 'DISCOUNT20',
                'subtotal' => 150.00,
                'discount_amount' => 20.00,
                'total' => 130.00,
                'status' => StatusOrderEnum::SHIPPED->value,
            ],
        ];

        foreach ($orders as $order) {
            Order::create($order);
        }
    }
}
