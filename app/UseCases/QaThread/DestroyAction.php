<?php

/** 回答追加と直列化して質問を物理削除する。 */

declare(strict_types=1);

namespace App\UseCases\QaThread;

use App\Models\QaThread;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

final class DestroyAction
{
    public function __invoke(User $user, QaThread $thread): void
    {
        DB::transaction(function () use ($user, $thread): void {
            $locked = QaThread::query()->lockForUpdate()->findOrFail($thread->id);
            Gate::forUser($user)->authorize('delete', $locked);
            $locked->delete();
        });
    }
}
