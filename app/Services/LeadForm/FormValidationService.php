<?php

declare(strict_types=1);

namespace App\Services\LeadForm;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class FormValidationService
{
    private const ALLOWED_FIELD_TYPES = [
        'text',
        'email',
        'phone',
        'textarea',
        'select',
        'checkbox',
        'radio',
        'date',
        'number',
        'file',
        'hidden'
    ];

    public function validateFields(array $fields): array
    {
        $validator = Validator::make(['fields' => $fields], [
            'fields' => 'required|array|min:1',
            'fields.*.type' => 'required|string|in:' . implode(',', self::ALLOWED_FIELD_TYPES),
            'fields.*.name' => 'required|string|max:255',
            'fields.*.label' => 'nullable|string|max:255',
            'fields.*.placeholder' => 'nullable|string|max:255',
            'fields.*.required' => 'boolean',
            'fields.*.validation' => 'nullable|array',
            'fields.*.options' => 'required_if:fields.*.type,select,radio,checkbox|array',
            'fields.*.options.*' => 'required_if:fields.*.type,select,radio,checkbox|string|max:255',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $this->processFields($fields);
    }

    private function processFields(array $fields): array
    {
        $processedFields = [];
        $errors = [];

        foreach ($fields as $index => $field) {
            try {
                $processedFields[] = $this->processField($field);
            } catch (\Exception $e) {
                $errors[] = "Field {$index}: " . $e->getMessage();
            }
        }

        return [
            'isValid' => empty($errors),
            'fields' => $processedFields,
            'errors' => $errors
        ];
    }

    private function processField(array $field): array
    {
        $field = $this->setDefaultValues($field);
        $field = $this->validateFieldSpecificRules($field);
        $field = $this->sanitizeFieldValues($field);

        return $field;
    }

    private function setDefaultValues(array $field): array
    {
        return array_merge([
            'label' => ucfirst($field['name']),
            'placeholder' => '',
            'required' => false,
            'validation' => [],
            'options' => [],
            'attributes' => [],
            'class' => '',
            'wrapper_class' => '',
            'help_text' => ''
        ], $field);
    }

    private function validateFieldSpecificRules(array $field): array
    {
        switch ($field['type']) {
            case 'email':
                $field['validation'][] = 'email';
                break;
            case 'phone':
                $field['validation'][] = 'regex:/^([0-9\s\-\+\(\)]*)$/';
                break;
            case 'number':
                $field['validation'][] = 'numeric';
                break;
            case 'date':
                $field['validation'][] = 'date';
                break;
            case 'file':
                if (!isset($field['validation']['mimes'])) {
                    $field['validation']['mimes'] = 'pdf,doc,docx,jpg,jpeg,png';
                }
                if (!isset($field['validation']['max'])) {
                    $field['validation']['max'] = 5120; // 5MB
                }
                break;
        }

        return $field;
    }

    private function sanitizeFieldValues(array $field): array
    {
        // Sanitize name to be URL-friendly
        $field['name'] = str_replace(' ', '_', strtolower($field['name']));

        // Ensure options are unique and indexed numerically
        if (!empty($field['options'])) {
            $field['options'] = array_values(array_unique($field['options']));
        }

        // Convert validation rules to Laravel format
        if (!empty($field['validation'])) {
            $field['validation'] = $this->formatValidationRules($field['validation']);
        }

        return $field;
    }

    private function formatValidationRules(array $rules): array
    {
        $formattedRules = [];

        foreach ($rules as $key => $rule) {
            if (is_string($key)) {
                $formattedRules[] = "$key:$rule";
            } else {
                $formattedRules[] = $rule;
            }
        }

        return $formattedRules;
    }
}
