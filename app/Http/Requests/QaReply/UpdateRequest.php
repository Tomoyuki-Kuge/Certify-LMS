<?php

/** 回答者本人による本文更新を検証する。 */

declare(strict_types=1);

namespace App\Http\Requests\QaReply;

use App\Http\Requests\QaThread\ContentRequest;

class UpdateRequest extends ContentRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('reply')) ?? false;
    }

    public function rules(): array
    {
        return ['body' => $this->textRules(5000)];
    }
}
