<?php

/** 掲示板の認可・検索・状態を検証する質問データを作る。 */

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\QaThreadStatus;
use App\Models\Certification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QaThreadFactory extends Factory
{
    public function definition(): array
    {
        return [
            'certification_id' => Certification::factory()->published(),
            'user_id' => User::factory()->student()->inProgress(),
            'title' => fake()->sentence(),
            'body' => fake()->paragraph(),
            'status' => QaThreadStatus::Open,
            'resolved_at' => null,
        ];
    }
}
