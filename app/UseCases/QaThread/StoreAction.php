<?php

/** 認証利用者を質問者として公開資格へ質問を保存する。 */

declare(strict_types=1);

namespace App\UseCases\QaThread;

use App\Enums\CertificationStatus;
use App\Enums\QaThreadStatus;
use App\Models\Certification;
use App\Models\QaThread;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

final class StoreAction
{
    public function __invoke(User $user, array $data): QaThread
    {
        return DB::transaction(function () use ($user, $data): QaThread {
            Gate::forUser($user)->authorize('create', QaThread::class);
            $certification = Certification::query()->sharedLock()->findOrFail($data['certification_id']);
            abort_unless($certification->status === CertificationStatus::Published, 403);

            return QaThread::create([
                'certification_id' => $certification->id,
                'user_id' => $user->id,
                'title' => $data['title'],
                'body' => $data['body'],
                'status' => QaThreadStatus::Open,
            ]);
        });
    }
}
