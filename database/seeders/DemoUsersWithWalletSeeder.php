<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;

class DemoUsersWithWalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 3 users
        User::factory(3)->create()->each(function ($user) {

            // Create wallet with random balance
            $wallet = Wallet::factory()->create([
                'user_id' => $user->id
            ]);

            // Generate random transactions (3–5)
            $transactionsCount = rand(3, 5);

            Transaction::factory($transactionsCount)->create([
                'wallet_id' => $wallet->id
            ]);
        });
    }
}
