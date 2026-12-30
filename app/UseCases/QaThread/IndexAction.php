<?php

/** 質問一覧を閲覧範囲・検索条件で絞り込み、関連を一括取得する。 */

declare(strict_types=1);

namespace App\UseCases\QaThread;

use App\Enums\CertificationStatus;
use App\Models\QaThread;
use App\Models\User;

final class IndexAction
{
    public function __invoke(User $user, array $filters): array
    {
        $query = QaThread::query()->visibleTo($user)->with(['user', 'certification'])->withCount('replies');

        foreach (['certification_id', 'status'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        if (isset($filters['keyword']) && $filters['keyword'] !== '') {
            // ワイルドカードを文字として扱い、本文の部分一致だけを検索する。
            $keyword = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $filters['keyword']);
            $query->whereRaw("body LIKE ? ESCAPE '!'", ['%'.$keyword.'%']);
        }

        return [
            'threads' => $query->orderByDesc('created_at')->orderByDesc('id')->paginate(20)->withQueryString(),
            'certifications' => QaThread::visibleCertifications($user)->orderBy('name')->get(),
            'filters' => array_replace(['certification_id' => '', 'status' => '', 'keyword' => ''], array_filter($filters, fn ($value) => $value !== null)),
            'publishedStatus' => CertificationStatus::Published,
        ];
    }
}
