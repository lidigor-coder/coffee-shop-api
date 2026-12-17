<?php

namespace Database\Seeders;

use App\Enums\BonusTransactionType;
use App\Enums\UserRole;
use App\Models\BonusTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@coffee.local'],
            [
                'name' => 'Администратор Сети',
                'phone' => '+375291111111',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'bonus_balance' => 0,
            ]
        );

        User::updateOrCreate(
            ['email' => 'barista@coffee.local'],
            [
                'name' => 'Алексей Бариста',
                'phone' => '+375292222222',
                'password' => Hash::make('password'),
                'role' => UserRole::Barista,
                'bonus_balance' => 0,
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@coffee.local'],
            [
                'name' => 'Мария Кофеман',
                'phone' => '+375293333333',
                'password' => Hash::make('password'),
                'role' => UserRole::Customer,
                'bonus_balance' => 500,
            ]
        );

        if ($customer->bonusTransactions()->count() === 0) {
            BonusTransaction::create([
                'user_id' => $customer->id,
                'type' => BonusTransactionType::Accrual,
                'amount' => 500,
                'description' => 'Приветственные бонусы за регистрацию',
                'expires_at' => now()->addMonths(6),
                'created_at' => now(),
            ]);
        }
    }
}
