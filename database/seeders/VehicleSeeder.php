<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            [
                'name' => 'Standard Sedan',
                'description' => 'Comfortable sedan perfect for business trips and airport transfers. Accommodates up to 3 passengers with standard luggage.',
                'max_passengers' => 3,
                'max_luggage' => 2,
                'base_price' => 45.00,
                'price_per_km' => 1.50,
                'is_active' => true,
            ],
            [
                'name' => 'Executive Sedan',
                'description' => 'Premium luxury sedan with leather seats and extra legroom. Ideal for corporate executives and VIP clients.',
                'max_passengers' => 3,
                'max_luggage' => 2,
                'base_price' => 75.00,
                'price_per_km' => 2.50,
                'is_active' => true,
            ],
            [
                'name' => 'SUV',
                'description' => 'Spacious SUV with ample room for passengers and luggage. Perfect for families or groups with extra baggage.',
                'max_passengers' => 6,
                'max_luggage' => 4,
                'base_price' => 90.00,
                'price_per_km' => 3.00,
                'is_active' => true,
            ],
            [
                'name' => 'Luxury Van',
                'description' => 'Premium van with comfortable seating for larger groups. Features climate control and entertainment system.',
                'max_passengers' => 8,
                'max_luggage' => 6,
                'base_price' => 120.00,
                'price_per_km' => 3.50,
                'is_active' => true,
            ],
            [
                'name' => 'Minibus',
                'description' => 'Spacious minibus for group transfers. Ideal for corporate events, weddings, or family reunions.',
                'max_passengers' => 14,
                'max_luggage' => 10,
                'base_price' => 180.00,
                'price_per_km' => 4.50,
                'is_active' => true,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            \App\Models\Vehicle::create($vehicle);
        }
    }
}
