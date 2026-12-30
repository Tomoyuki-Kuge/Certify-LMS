<?php

/** 一覧フィルタを検証し、不正値は安全な条件なし一覧へ戻す。 */

declare(strict_types=1);

namespace App\Http\Requests\QaThread;

use App\Enums\QaThreadStatus;
use App\Models\QaThread;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class IndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', QaThread::class) ?? false;
    }

    /** 空白だけの検索は条件なしとする。配列等の不正型は変換しない。 */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('keyword')) && preg_match('/^[\s\p{Z}]*$/u', $this->input('keyword')) === 1) {
            $this->merge(['keyword' => null]);
        }
    }

    public function rules(): array
    {
        return [
            'certification_id' => ['bail', 'nullable', 'ulid', Rule::in(QaThread::visibleCertifications($this->user())->pluck('id')->all())],
            'status' => ['nullable', Rule::enum(QaThreadStatus::class)],
            'keyword' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /** 不正入力をHTML属性へ復元せず、フラッシュで理由を伝える。 */
    protected function failedValidation(Validator $validator): void
    {
        $route = $this->routeIs('admin.*') ? 'admin.qa-board.index' : 'qa-board.index';

        throw new HttpResponseException(redirect()->route($route)->with('error', '検索条件が正しくありません。資格・解決状態・検索語を確認してください。'));
    }
}
