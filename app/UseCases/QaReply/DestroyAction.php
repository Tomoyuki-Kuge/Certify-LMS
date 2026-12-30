<?php

/** 親質問・回答の順にロックして回答を物理削除する。 */

declare(strict_types=1);

namespace App\UseCases\QaReply;

use App\Models\QaReply;
use App\Models\QaThread;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

final class DestroyAction
{
    public function __invoke(User $user, QaThread $thread, QaReply $reply): void
    {
        DB::transaction(function () use ($user, $thread, $reply): void {
            $parent = QaThread::query()->lockForUpdate()->findOrFail($thread->id);
            $locked = $parent->replies()->lockForUpdate()->findOrFail($reply->id);
            $locked->setRelation('thread', $parent);
            Gate::forUser($user)->authorize('delete', $locked);
            $locked->delete();
        });
    }
}
