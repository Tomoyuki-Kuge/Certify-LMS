<?php

/** 閲覧可能な質問への回答投稿を検証する。 */

declare(strict_types=1);

namespace App\Http\Requests\QaReply;

use App\Http\Requests\QaThread\ContentRequest;
use App\Models\QaReply;

class StoreRequest extends ContentRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', [QaReply::class, $this->route('thread')]) ?? false;
    }

    public function rules(): array
    {
        return ['body' => $this->textRules(5000)];
    }
}
