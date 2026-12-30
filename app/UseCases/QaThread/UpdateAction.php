<?php

/** ロック後に本人権限を再確認し、質問本文だけを更新する。 */

declare(strict_types=1);

namespace App\UseCases\QaThread;

use App\Models\QaThread;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

final class UpdateAction
{
    public function __invoke(User $user, QaThread $thread, array $data): void
    {
        DB::transaction(function () use ($user, $thread, $data): void {
            $locked = QaThread::query()->lockForUpdate()->findOrFail($thread->id);
            Gate::forUser($user)->authorize('update', $locked);
            $locked->update(['title' => $data['title'], 'body' => $data['body']]);
        });
    }
}
