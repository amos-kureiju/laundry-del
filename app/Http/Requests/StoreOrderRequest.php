<?php

namespace App\Http\Requests;

use App\Support\LaundryCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'dormitory' => ['required', 'string', Rule::in(LaundryCatalog::dormitoryNames())],
            'room_number' => ['nullable', 'string', 'max:20'],
            'clothing_items' => ['nullable', 'array'],
            'clothing_items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
            'clothing_list' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:500'],
            'weight' => ['required', 'numeric', 'min:0.1', 'max:' . LaundryCatalog::MAX_WEIGHT_KG],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $items = LaundryCatalog::sanitizeClothingItems($this->input('clothing_items'));
            $text = trim((string) $this->input('clothing_list'));

            if (empty($items) && $text === '') {
                $validator->errors()->add('clothing_items', 'Pilih minimal 1 kategori pakaian atau isi rincian pakaian.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'dormitory.in' => 'Pilih asrama IT Del yang valid.',
            'weight.min' => 'Berat minimal 0.1 kg.',
            'weight.max' => 'Berat maksimal ' . LaundryCatalog::MAX_WEIGHT_KG . ' kg per laundry bag.',
        ];
    }
}

