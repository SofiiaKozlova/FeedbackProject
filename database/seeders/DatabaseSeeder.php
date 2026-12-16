<?php

namespace Database\Seeders;

use App\Models\Feedback;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Створюємо 5 тестових користувачів.
        // Фіксовані email не дозволяють створювати дублікати при повторному запуску.
        $users = collect();

        foreach (range(1, 5) as $number) {
            $email = "reader{$number}@example.test";

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => fake()->name(),
                    'password' => 'password',
                    'email_verified_at' => now(),
                ]
            );

            $users->push($user);
        }

        // Для кожного користувача створюємо відгуки до чотирьох.
        // Це дозволяє безпечно повторювати db:seed без дублювання до 20 відгуків.
        foreach ($users as $user) {
            $existingCount = Feedback::query()
                ->where('user_id', $user->id)
                ->count();

            for ($i = $existingCount; $i < 4; $i++) {
                Feedback::query()->create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'message' => fake()->realText(200),
                ]);
            }
        }
    }
}
