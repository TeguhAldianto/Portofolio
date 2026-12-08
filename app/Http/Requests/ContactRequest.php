<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:5000',
        ];
    }

    /**
     * Honeypot: field "website" disembunyikan dari pengguna asli, hanya bot yang mengisinya.
     */
    public function isSpam(): bool
    {
        return $this->filled('website');
    }
}
