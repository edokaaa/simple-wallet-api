<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Transaction;
use App\Enums\TransactionTypes;
use App\Enums\TransferStatus;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'wallet_id' => null,
            'type' => $this->faker->randomElement([
                TransactionTypes::CREDIT,
                TransactionTypes::DEBIT
            ]),
            'amount' => $this->faker->randomFloat(2, 100, 1000),
            'reference' => Str::uuid(),
            'description' => $this->faker->sentence(),
            'status' => TransferStatus::SUCCESS,
        ];
    }
}
