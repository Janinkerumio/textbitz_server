<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\PhilippineMobileNumber;

class RecipientsRequest extends FormRequest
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
            'recipients' => 'required|array|min:1',
            'recipients.*.blast_id' => 'required|integer',
            'recipients.*.local_contact_id' => 'required|integer',
            'recipients.*.phone_num' => ['required', 'string', new PhilippineMobileNumber],
            'recipients.*.contact_name' => 'required|string|max:180',
            'recipients.*.message' => 'required|string|max:255',
        ];
    }
}
