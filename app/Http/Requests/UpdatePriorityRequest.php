<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePriorityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $priorityId = $this->route('priority')?->id ?? $this->route('priority');
        
        return [
            'name' => ['required', 'string', 'max:50', 'unique:priorities,name,' . $priorityId],
            'description' => ['nullable', 'string', 'max:255'],
            'sla_hours' => ['required', 'integer', 'min:1', 'max:8760'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Nama prioritas sudah digunakan.',
            'sla_hours.min' => 'SLA minimal 1 jam.',
            'sla_hours.max' => 'SLA maksimal 8760 jam (1 tahun).',
        ];
    }
}