<?php

namespace App\Http\Requests;

use App\Support\LaundryCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $order = $this->route('order');
        return $this->user() && $order && $this->user()->can('update', $order);
    }

    public function rules(): array
    {
        $rules = [
            'customer_name' => ['required', 'string', 'max:255'],
            'dormitory' => ['required', 'string', Rule::in(LaundryCatalog::dormitoryNames())],
            'room_number' => ['nullable', 'string', 'max:20'],
            'clothing_items' => ['nullable', 'array'],
            'clothing_items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
            'clothing_list' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:500'],
            'weight' => ['required', 'numeric', 'min:0.1', 'max:' . LaundryCatalog::MAX_WEIGHT_KG],
        ];

        if ($this->user()?->isAdmin()) {
            $rules['status'] = ['required', 'string', Rule::in(array_merge(LaundryCatalog::statusKeys(), ['Pending']))];
            $rules['status_note'] = ['nullable', 'string', 'max:255'];
        }

        return $rules;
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
}

