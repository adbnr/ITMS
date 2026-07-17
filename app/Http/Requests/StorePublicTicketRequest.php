<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Priority;

class StorePublicTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public — no auth required
    }

    public function rules(): array
    {
        $activePriorityNames = Priority::active()->pluck('name')->toArray();

        return [
            // Reporter data
            'full_name' => 'required|string|max:255',
            'department' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20|regex:/^[0-9+\-\s]+$/',
            'email' => 'required|email|max:255',

            // Ticket data
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'category_id' => 'required|exists:categories,id',
            'priority' => 'required|in:' . implode(',', $activePriorityNames),

            // Attachment (optional, multiple - max 5 files)
            'attachment' => 'nullable|array|max:5',
            'attachment.*' => 'file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx',
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'department.required' => 'Departemen wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'title.required' => 'Judul laporan wajib diisi.',
            'description.required' => 'Deskripsi kendala wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'priority.required' => 'Prioritas wajib dipilih.',
            'attachment.max' => 'Maksimal 5 lampiran.',
            'attachment.*.max' => 'Ukuran file maksimal 5MB.',
            'attachment.*.mimes' => 'File harus bertipe: jpg, png, pdf, doc, docx.',
        ];
    }
}
