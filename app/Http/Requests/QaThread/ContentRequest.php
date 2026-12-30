<?php

/** 質問・回答本文の共通検証と日本語の入力エラーを定義する。 */

declare(strict_types=1);

namespace App\Http\Requests\QaThread;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

abstract class ContentRequest extends FormRequest
{
    /** 不正な型をOld Inputへ渡さず、通常の文字列・空欄・選択値を保持する。 */
    protected function failedValidation(Validator $validator): void
    {
        if ($this->expectsJson()) {
            parent::failedValidation($validator);
        }

        $input = $this->only(['certification_id', 'title', 'body']);
        foreach ($input as $field => $value) {
            if (! is_string($value) && $value !== null) {
                // 空欄としてキーを残し、編集画面が保存済み本文へ戻すことも防ぐ。
                $input[$field] = '';
            }
        }

        $response = redirect()->to($this->getRedirectUrl())
            ->withInput($input)
            ->withErrors($validator, $this->errorBag);

        throw new ValidationException($validator, $response, $this->errorBag);
    }

    /** Unicode空白だけの入力を拒否し、本文の内部改行は維持する。 */
    protected function textRules(int $max): array
    {
        return ['bail', 'required', 'string', 'max:'.$max, 'regex:/[^\s\p{Z}]/u'];
    }

    public function attributes(): array
    {
        return ['title' => 'タイトル', 'body' => '本文', 'certification_id' => '資格'];
    }

    public function messages(): array
    {
        return [
            'required' => ':attributeを入力してください。',
            'string' => ':attributeは文字列で入力してください。',
            'max' => ':attributeは:max文字以内で入力してください。',
            'regex' => ':attributeは空白以外の文字を入力してください。',
            'ulid' => ':attributeを正しく選択してください。',
            'exists' => '公開中の資格を選択してください。',
        ];
    }
}
