<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class WorkoutRequest extends FormRequest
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
            'performed_on' => ['required', 'date', 'before_or_equal:today'],
            'memo' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'performed_on.required' => '日付を入力してください。',
            'performed_on.date' => '日付は正しい日付で入力してください。',
            'performed_on.before_or_equal' => '日付は今日以前にしてください。',
            'memo.string' => 'メモは文字列で入力してください。',
            'memo.max' => 'メモは255文字以内で入力してください。',
        ];
    }
}
