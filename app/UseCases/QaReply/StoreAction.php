<?php

/** 親質問をロックし、削除と競合しない回答追加を行う。 */

declare(strict_types=1);

namespace App\UseCases\QaReply;

use App\Models\QaReply;
use App\Models\QaThread;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

final class StoreAction
{
    public function __invoke(User $user, QaThread $thread, array $data): QaReply
    {
        return DB::transaction(function () use ($user, $thread, $data): QaReply {
            $locked = QaThread::query()->lockForUpdate()->findOrFail($thread->id);
            Gate::forUser($user)->authorize('create', [QaReply::class, $locked]);

            return $locked->replies()->create(['user_id' => $user->id, 'body' => $data['body']]);
        });
    }
}
