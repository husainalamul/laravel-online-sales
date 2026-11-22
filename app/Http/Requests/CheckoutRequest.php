<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->role === 'customer';
    }

    public function rules(): array
    {
        return [
            'shipping_service_id' => [
                'required',
                'integer',
                Rule::exists('shipping_services', 'id')->where('is_active', true),
            ],
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_service_id.required' => 'Silakan pilih layanan ekspedisi pengiriman.',
            'shipping_service_id.exists' => 'Layanan ekspedisi yang dipilih tidak tersedia.',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor telepon penerima wajib diisi.',
            'shipping_address.required' => 'Alamat lengkap pengiriman wajib diisi.',
        ];
    }
}