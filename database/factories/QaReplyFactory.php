<?php

/** 回答の本人制限と質問への従属関係を検証するデータを作る。 */

declare(strict_types=1);

namespace Database\Factories;

use App\Models\QaThread;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QaReplyFactory extends Factory
{
    public function definition(): array
    {
        return ['qa_thread_id' => QaThread::factory(), 'user_id' => User::factory(), 'body' => fake()->paragraph()];
    }
}
