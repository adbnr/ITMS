<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'category_id' => ['sometimes', 'required', 'exists:categories,id'],
            'priority' => ['sometimes', 'required', 'in:Low,Medium,High,Critical'],
            'status' => ['sometimes', 'required', 'in:Open,In Progress,On Hold,Resolved,Closed'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'resolution_note' => ['nullable', 'string'],
            'on_hold_reason' => ['nullable', 'string', 'in:waiting_for_parts,waiting_for_vendor,waiting_for_user,waiting_for_approval'],
            'on_hold_note' => ['nullable', 'string'],
        ];
    }
}
