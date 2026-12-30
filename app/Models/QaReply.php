<?php

/** 質問への回答と投稿者・親質問の関連を管理する。 */

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QaReply extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = ['qa_thread_id', 'user_id', 'body'];

    /** 回答の親質問。 */
    public function thread(): BelongsTo
    {
        return $this->belongsTo(QaThread::class, 'qa_thread_id');
    }

    /** 回答を投稿した利用者。 */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
