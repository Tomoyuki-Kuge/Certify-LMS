<?php

/** 掲示板の利用状態・担当資格・質問の本人操作を認可する。 */

declare(strict_types=1);

namespace App\Policies;

use App\Enums\CertificationStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\QaThread;
use App\Models\User;

class QaThreadPolicy
{
    /** 管理者以外は受講中・在籍中の利用者に限定する。 */
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::Admin
            || ($user->status === UserStatus::InProgress
                && in_array($user->role, [UserRole::Student, UserRole::Coach], true));
    }

    /** 公開資格とコーチの担当範囲を照合する。 */
    public function view(User $user, QaThread $thread): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        if (! $this->viewAny($user) || $thread->certification?->status !== CertificationStatus::Published) {
            return false;
        }

        if ($user->role === UserRole::Coach) {
            $user->loadMissing('assignedCertifications');

            return $user->assignedCertifications->contains('id', $thread->certification_id);
        }

        return true;
    }

    /** 新規質問は受講中の受講生のみ許可する。 */
    public function create(User $user): bool
    {
        return $user->role === UserRole::Student && $user->status === UserStatus::InProgress;
    }

    /** 内容編集と解決切替は質問者本人のみ許可する。 */
    public function update(User $user, QaThread $thread): bool
    {
        return $this->view($user, $thread) && $this->create($user) && $thread->user_id === $user->id;
    }

    /** 本人削除は回答0件を最新DB値で確認する。 */
    public function delete(User $user, QaThread $thread): bool
    {
        return $user->role === UserRole::Admin
            || ($this->update($user, $thread) && ! $thread->replies()->exists());
    }

    /** 解決操作の権限は内容編集と同じ本人条件。 */
    public function resolve(User $user, QaThread $thread): bool
    {
        return $this->update($user, $thread);
    }

    /** 未解決への復帰も本人に限定する。 */
    public function unresolve(User $user, QaThread $thread): bool
    {
        return $this->update($user, $thread);
    }
}
