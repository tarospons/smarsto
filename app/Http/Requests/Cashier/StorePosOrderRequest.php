<?php

namespace App\Http\Requests\Cashier;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePosOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCashier() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'customer_type' => ['required', Rule::in([Order::CUSTOMER_WALK_IN, Order::CUSTOMER_MEMBER])],
            'member_id' => ['nullable', 'required_if:customer_type,MEMBER', 'integer', 'exists:members,id'],
            'payment_method' => ['required', Rule::in([Payment::METHOD_TUNAI, Payment::METHOD_QRIS])],
            'cash_received' => ['nullable', 'required_if:payment_method,TUNAI', 'numeric', 'min:0'],
            'pickup_time' => ['nullable', Rule::in([Order::PICKUP_ISTIRAHAT_1, Order::PICKUP_ISTIRAHAT_2])],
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
            'member_id.required_if' => 'Pilih data Member terlebih dahulu untuk transaksi Member.',
            'cash_received.required_if' => 'Masukkan nominal uang tunai yang diterima.',
            'items.required' => 'Tambahkan minimal 1 item menu pada transaksi POS.',
        ];
    }
}
