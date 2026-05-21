<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    // User::factory(10)->create();

        // create or find test users
        User::firstOrCreate(
            ['email' => 'buyer@example.com'],
            [
                'name' => 'Test Buyer',
                'password' => bcrypt('password'),
                'role' => 'buyer',
            ]
        );

        User::firstOrCreate(
            ['email' => 'seller@example.com'],
            [
                'name' => 'Test Seller',
                'password' => bcrypt('password'),
                'role' => 'seller',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Test Admin',
                'password' => bcrypt('12345678'),
                'role' => 'admin',
            ]
        );

        // create sample products if none exist and assign them to the seller account
        if (Product::count() === 0) {
            $seller = User::where('email', 'seller@example.com')->first();
            Product::factory()->count(30)->create([
                'user_id' => $seller ? $seller->id : null,
            ]);
        }
    }
}