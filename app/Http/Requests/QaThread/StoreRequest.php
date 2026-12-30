<?php

/** 質問作成時の公開資格と必須本文を検証する。 */

declare(strict_types=1);

namespace App\Http\Requests\QaThread;

use App\Enums\CertificationStatus;
use App\Models\QaThread;
use Illuminate\Validation\Rule;

class StoreRequest extends ContentRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', QaThread::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'certification_id' => ['bail', 'required', 'ulid', Rule::exists('certifications', 'id')->where('status', CertificationStatus::Published->value)],
            'title' => $this->textRules(200),
            'body' => $this->textRules(5000),
        ];
    }
}
