<?php

/** 質問詳細の回答と投稿者をまとめて取得する。 */

declare(strict_types=1);

namespace App\UseCases\QaThread;

use App\Models\QaThread;

final class ShowAction
{
    public function __invoke(QaThread $thread): QaThread
    {
        $thread->load(['user', 'certification', 'replies.user'])->loadCount('replies');

        foreach ($thread->replies as $reply) {
            // 回答Policyが同じ親を再問い合わせしないよう関連を設定する。
            $reply->setRelation('thread', $thread);
        }

        return $thread;
    }
}
