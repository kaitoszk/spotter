<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateBodyWeightRequest extends StoreBodyWeightRequest
{
    /**
     * 登録時と同じルールで、日付の重複チェックだけ自分自身を除く。
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'measured_on' => ['required', 'date', 'before_or_equal:today', Rule::unique('body_weights')->ignore($this->route('body_weight'))],
            'weight_kg' => ['required', 'numeric', 'decimal:0,1', 'gt:0', 'max:999.9'],
        ];
    }
}
