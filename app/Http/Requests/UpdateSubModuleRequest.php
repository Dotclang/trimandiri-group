<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubModuleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'module_id' => ['required', 'exists:modules,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sub_modules', 'name')
                    ->where(fn ($query) => $query->where('module_id', $this->integer('module_id')))
                    ->ignore($this->route('subModule')->id),
            ],
            'description' => ['nullable', 'string'],
        ];
    }
}
