<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['available' => $this->boolean('available')]);
    }

    public function rules(): array
    {
        return [
            'clinic_id'        => ['required', 'exists:clinics,id'],
            'specialty_id'     => ['required', 'exists:specialties,id'],
            'name'             => ['required', 'string', 'max:100'],
            'experience_years' => ['required', 'integer', 'between:0,60'],
            'fee'              => ['required', 'integer', 'min:0', 'max:500'],
            'available'        => ['boolean'],
            'avatar'           => ['nullable', 'url', 'max:255'],
            'bio'              => ['required', 'string', 'max:500'],
        ];
    }

    public function validated($key = null, $default = null)
    {
        $data = parent::validated();
        $data['avatar'] ??= '';

        return data_get($data, $key, $default);
    }
}
