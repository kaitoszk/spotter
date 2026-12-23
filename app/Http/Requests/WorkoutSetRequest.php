<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class WorkoutSetRequest extends FormRequest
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
            'exercise_id' => ['bail', 'required', 'integer', 'exists:exercises,id'],
            'weight_kg' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999.99'],
            'reps' => ['required', 'integer', 'min:1', 'max:999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'exercise_id.required' => '種目を選択してください。',
            'exercise_id.integer' => '種目の値が正しくありません。',
            'exercise_id.exists' => '種目の値が正しくありません。',
            'weight_kg.required' => '重量を入力してください。',
            'weight_kg.numeric' => '重量は数値で入力してください。',
            'weight_kg.decimal' => '重量は小数2桁までで入力してください。',
            'weight_kg.min' => '重量は0以上にしてください。',
            'weight_kg.max' => '重量は999.99以下にしてください。',
            'reps.required' => '回数を入力してください。',
            'reps.integer' => '回数は整数で入力してください。',
            'reps.min' => '回数は1以上にしてください。',
            'reps.max' => '回数は999以下にしてください。',
        ];
    }
}
