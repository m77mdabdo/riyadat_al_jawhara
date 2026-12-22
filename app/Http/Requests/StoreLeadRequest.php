<?php

namespace App\Http\Requests;

use App\Support\ContactForm;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    /** Arabic-Indic and Persian digits → 0-9. */
    private const DIGITS = [
        '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
        '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
        '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Optional fields follow Website Content → Pages → Contact.
        $presence = fn (string $field) => ContactForm::requires($field) ? 'required' : 'nullable';

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s\-()]{7,30}$/'],
            // not_regex: Laravel 12.60+ fixed the CRLF advisory in the `email` rule,
            // but the rule still accepts some control characters (e.g. NUL in the
            // local part), so we keep refusing all of them (see SecurityTest).
            'email' => [$presence('email'), 'email', 'max:255', 'not_regex:/[\x00-\x1F\x7F]/'],
            'city' => [$presence('city'), 'string', 'max:255'],
            // Only records currently shown on the site may be referenced.
            'service_id' => [$presence('service_id'), Rule::exists('services', 'id')->where('is_active', true)],
            'stone_type_id' => [$presence('stone_type_id'), Rule::exists('stone_types', 'id')->where('is_active', true)],
            'area_m2' => [$presence('area_m2'), 'integer', 'min:1', 'max:1000000'],
            'project_id' => ['nullable', Rule::exists('projects', 'id')->where('is_active', true)],
            'message' => [$presence('message'), 'string', 'max:2000'],
            'consent' => ['accepted'],
            'website' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Arabic keyboards type Arabic-Indic (٠-٩) or Persian (۰-۹) digits;
     * normalize them so the phone rule and staff see plain 0-9.
     */
    protected function prepareForValidation(): void
    {
        // Values of fields the form doesn't show are ignored.
        foreach (array_keys(ContactForm::FIELDS) as $field) {
            if (! ContactForm::shows($field)) {
                $this->merge([$field => null]);
            }
        }

        if (is_string($this->input('area_m2'))) {
            $area = trim(strtr($this->input('area_m2'), self::DIGITS));
            $this->merge(['area_m2' => $area === '' ? null : $area]);
        }

        if (is_string($this->input('phone'))) {
            $this->merge([
                'phone' => trim(strtr($this->input('phone'), self::DIGITS)),
            ]);
        }
    }

    public function attributes(): array
    {
        return [
            'consent' => __('site.contact.consent_attribute'),
        ];
    }
}
