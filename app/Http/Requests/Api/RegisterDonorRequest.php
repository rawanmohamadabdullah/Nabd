<?php

namespace App\Http\Requests\Api;

use App\Enums\BloodType;
use App\Enums\Gender;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterDonorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Age and weight limits are eligibility rules (BR-01), not registration rules.
     *
     * @return array<string, array<int, ValidationRule|string|\Stringable>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/', Rule::unique('users', 'phone')],
            'password' => ['required', 'string', 'min:8'],
            'city_id' => ['required', 'integer', Rule::exists('cities', 'id')],
            'blood_type' => ['required', Rule::in(array_column(BloodType::cases(), 'value'))],
            'birth_date' => ['required', 'date_format:Y-m-d', 'before:today'],
            'gender' => ['required', Rule::in(array_column(Gender::cases(), 'value'))],
            'weight' => ['required', 'numeric', 'between:1,500'],
            'last_donation_date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'حقل :attribute مطلوب.',
            'string' => 'حقل :attribute يجب أن يكون نصاً.',
            'max' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً.',
            'min' => 'حقل :attribute يجب ألا يقل عن :min أحرف.',
            'email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'unique' => ':attribute مستخدم مسبقاً.',
            'phone.regex' => 'رقم الهاتف يجب أن يتكون من 8 إلى 15 رقماً.',
            'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',
            'numeric' => 'حقل :attribute يجب أن يكون رقماً.',
            'between' => 'حقل :attribute يجب أن يكون بين :min و :max.',
            'exists' => 'قيمة :attribute المختارة غير موجودة.',
            'in' => 'قيمة :attribute غير صحيحة.',
            'date_format' => 'حقل :attribute يجب أن يكون بالصيغة YYYY-MM-DD.',
            'before' => 'حقل :attribute يجب أن يكون تاريخاً في الماضي.',
            'before_or_equal' => 'حقل :attribute لا يمكن أن يكون في المستقبل.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الهاتف',
            'password' => 'كلمة المرور',
            'city_id' => 'المدينة',
            'blood_type' => 'فصيلة الدم',
            'birth_date' => 'تاريخ الميلاد',
            'gender' => 'الجنس',
            'weight' => 'الوزن',
            'last_donation_date' => 'تاريخ آخر تبرع',
        ];
    }
}
