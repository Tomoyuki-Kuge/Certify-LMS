<?php

/** 資格別質問の状態・関連・閲覧範囲を管理する。 */

declare(strict_types=1);

namespace App\Models;

use App\Enums\CertificationStatus;
use App\Enums\QaThreadStatus;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QaThread extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = ['certification_id', 'user_id', 'title', 'body', 'status', 'resolved_at'];

    protected $casts = ['status' => QaThreadStatus::class, 'resolved_at' => 'datetime'];

    /** 質問を投稿した利用者。 */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** 質問の属する資格。 */
    public function certification(): BelongsTo
    {
        return $this->belongsTo(Certification::class);
    }

    /** 回答は投稿順で表示する。 */
    public function replies(): HasMany
    {
        return $this->hasMany(QaReply::class)->orderBy('created_at')->orderBy('id');
    }

    /** ロールに応じた資格候補を返し、ページ分割前の範囲制限にも使う。 */
    public static function visibleCertifications(User $user): Builder
    {
        $query = Certification::query();

        if ($user->role !== UserRole::Admin) {
            $query->where('status', CertificationStatus::Published);
        }

        if ($user->role === UserRole::Coach) {
            $query->whereIn('id', $user->coachingCertificationIds());
        }

        return $query;
    }

    /** 閲覧範囲は件数集計・ページ分割より先に適用する。 */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->whereIn('certification_id', self::visibleCertifications($user)->select('certifications.id'));
    }
}
