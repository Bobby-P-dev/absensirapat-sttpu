<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRapatRequest extends FormRequest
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
            'nama_acara' => 'required|string|max:255',
            'divisi_penyelenggara' => 'required|string|max:255',
            'ruang_acara' => 'required|string|max:255',
            'waktu_acara' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
        ];
    }
}
