<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BlastRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:50',
            'template_id' => 'nullable|integer',
            'message' => 'required|string|max:255',
            'slug' => 'required|string|max:80',
            'send_mode' => 'required|in:now,scheduled,alltimes',
            'type' => 'required|in:automation,campaign',
            'local_uuid' => 'required|string',
        ];
    }
}
