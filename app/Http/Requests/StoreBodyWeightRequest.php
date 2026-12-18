<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBodyWeightRequest extends FormRequest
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
            'measured_on' => ['required', 'date', 'before_or_equal:today', Rule::unique('body_weights')],
            'weight_kg' => ['required', 'numeric', 'decimal:0,1', 'gt:0', 'max:999.9'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'measured_on.required' => '測定日を入力してください。',
            'measured_on.date' => '測定日は正しい日付で入力してください。',
            'measured_on.before_or_equal' => '測定日は今日以前の日付にしてください。',
            'measured_on.unique' => 'この日付はすでに記録されています。',
            'weight_kg.required' => '体重を入力してください。',
            'weight_kg.numeric' => '体重は数値で入力してください。',
            'weight_kg.decimal' => '体重は小数1桁までで入力してください。',
            'weight_kg.gt' => '体重は0より大きい値にしてください。',
            'weight_kg.max' => '体重は999.9以下にしてください。',
        ];
    }
}
