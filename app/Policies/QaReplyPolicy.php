<?php

/** 回答の投稿と本人編集・管理者削除を認可する。 */

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\QaReply;
use App\Models\QaThread;
use App\Models\User;

class QaReplyPolicy
{
    /** 管理者の回答投稿を拒否し、質問と同じ閲覧範囲を適用する。 */
    public function create(User $user, QaThread $thread): bool
    {
        return $user->role !== UserRole::Admin && $user->can('view', $thread);
    }

    /** 回答の編集は閲覧可能な投稿者本人のみ。 */
    public function update(User $user, QaReply $reply): bool
    {
        return $reply->user_id === $user->id && $this->create($user, $reply->thread);
    }

    /** 管理者は任意の回答を削除できる。 */
    public function delete(User $user, QaReply $reply): bool
    {
        return $user->role === UserRole::Admin || $this->update($user, $reply);
    }
}
