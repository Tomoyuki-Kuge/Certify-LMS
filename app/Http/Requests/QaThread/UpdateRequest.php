<?php

/** 質問者本人による本文更新を検証し、資格変更を入力対象から除く。 */

declare(strict_types=1);

namespace App\Http\Requests\QaThread;

class UpdateRequest extends ContentRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('thread')) ?? false;
    }

    public function rules(): array
    {
        return ['title' => $this->textRules(200), 'body' => $this->textRules(5000)];
    }
}
