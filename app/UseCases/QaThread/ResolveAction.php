<?php

/** 本人による解決状態設定を行い、同じ状態への再操作で日時を変えない。 */

declare(strict_types=1);

namespace App\UseCases\QaThread;

use App\Enums\QaThreadStatus;
use App\Models\QaThread;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

final class ResolveAction
{
    public function __invoke(User $user, QaThread $thread, bool $resolved): void
    {
        DB::transaction(function () use ($user, $thread, $resolved): void {
            $locked = QaThread::query()->lockForUpdate()->findOrFail($thread->id);
            Gate::forUser($user)->authorize($resolved ? 'resolve' : 'unresolve', $locked);
            $locked->update([
                'status' => $resolved ? QaThreadStatus::Resolved : QaThreadStatus::Open,
                'resolved_at' => $resolved ? ($locked->resolved_at ?? now()) : null,
            ]);
        });
    }
}
