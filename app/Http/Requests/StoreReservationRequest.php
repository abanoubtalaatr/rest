<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'اسم العميل مطلوب.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'reservation_date.required' => 'تاريخ الحجز مطلوب.',
            'reservation_date.after_or_equal' => 'لا يمكن الحجز في تاريخ سابق.',
            'reservation_time.required' => 'وقت الحجز مطلوب.',
            'guests_count.required' => 'عدد الأفراد مطلوب.',
            'guests_count.min' => 'يجب أن يكون عدد الأفراد 1 على الأقل.',
        ];
    }
}
