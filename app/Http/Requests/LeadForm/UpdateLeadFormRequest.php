<?php

declare(strict_types=1);

namespace App\Http\Requests\LeadForm;

class UpdateLeadFormRequest extends StoreLeadFormRequest
{
    public function authorize(): bool
    {
        $form = $this->route('form');
        return $this->user()->can('update', $form);
    }

    public function rules(): array
    {
        $rules = parent::rules();
        
        // Make some fields optional during update
        $rules['name'] = ['sometimes', 'required', 'string', 'max:255'];
        $rules['fields'] = ['sometimes', 'required', 'array', 'min:1'];

        return $rules;
    }
}
