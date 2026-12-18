<?php

namespace App\Http\Requests;

use App\Enums\BodyPart;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExerciseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('exercises', 'name')->ignore($this->route('exercise'))],
            'body_part' => ['required', Rule::enum(BodyPart::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => '種目名',
            'body_part' => '部位',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attributeを入力してください。',
            'string' => ':attributeは文字列で入力してください。',
            'max' => ':attributeは:max文字以内で入力してください。',
            'unique' => 'その:attributeはすでに登録されています。',
            'body_part.required' => ':attributeを選択してください。',
            'body_part.enum' => ':attributeの値が正しくありません。',
        ];
    }
}
