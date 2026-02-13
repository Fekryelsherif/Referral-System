<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReferralPointRuleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()->type === 'admin';

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        return [
            'level'  => 'nullable|integer',
            'points' => 'required|integer|min:0',
        ];

    }

    protected function failedAuthorization()
    {
        abort(403, 'غير مصرح لك بتنفيذ هذا الإجراء');
    }
}
