<?php

namespace App\Http\Requests\Member;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMember() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'pickup_time' => ['required', Rule::in([Order::PICKUP_ISTIRAHAT_1, Order::PICKUP_ISTIRAHAT_2])],
            'payment_method' => ['required', Rule::in([Payment::METHOD_TUNAI, Payment::METHOD_QRIS])],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pickup_time.required' => 'Pilih slot waktu pengambilan istirahat terlebih dahulu.',
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'items.required' => 'Keranjang belanja masih kosong.',
            'items.min' => 'Tambahkan minimal 1 menu sebelum checkout.',
        ];
    }
}
