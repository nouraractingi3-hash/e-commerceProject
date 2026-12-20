<?php

namespace Database\Seeders;

use App\Models\Address;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $addresses = [
            ['street' => '123 Main St', 'city' => 'New York', 'building_number' => '1A'],
            ['street' => '456 Elm St', 'city' => 'Los Angeles', 'building_number' => '2B'],
            ['street' => '789 Oak St', 'city' => 'Chicago', 'building_number' => '3C'],
        ];
        foreach ($addresses as $address) {
            Address::create([
                'street' => $address['street'],
                'city' => $address['city'],
                'building_number' => $address['building_number'],
            ]);
        }
    }
}
