<?php

/** 親質問・回答の順にロックして本人の回答本文を更新する。 */

declare(strict_types=1);

namespace App\UseCases\QaReply;

use App\Models\QaReply;
use App\Models\QaThread;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

final class UpdateAction
{
    public function __invoke(User $user, QaThread $thread, QaReply $reply, array $data): void
    {
        DB::transaction(function () use ($user, $thread, $reply, $data): void {
            $parent = QaThread::query()->lockForUpdate()->findOrFail($thread->id);
            $locked = $parent->replies()->lockForUpdate()->findOrFail($reply->id);
            $locked->setRelation('thread', $parent);
            Gate::forUser($user)->authorize('update', $locked);
            $locked->update(['body' => $data['body']]);
        });
    }
}
