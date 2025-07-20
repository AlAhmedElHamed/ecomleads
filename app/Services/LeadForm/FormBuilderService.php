<?php

namespace App\Services\LeadForm;

use App\Models\LeadForm;
use App\Models\Team;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class FormBuilderService
{
    /**
     * Create a new lead form.
     *
     * @param array $data
     * @param Team $team
     * @return LeadForm
     */
    public function create(array $data, Team $team): LeadForm
    {
        $data['team_id'] = $team->id;
        $data['uuid'] = Str::uuid();
        $data['settings'] = $this->getDefaultSettings($data['settings'] ?? []);

        $form = LeadForm::create($data);
        
        // Clear any cached form data
        $this->clearFormCache($form);

        return $form;
    }

    /**
     * Update an existing lead form.
     *
     * @param LeadForm $form
     * @param array $data
     * @return LeadForm
     */
    public function update(LeadForm $form, array $data): LeadForm
    {
        if (isset($data['settings'])) {
            $data['settings'] = array_merge(
                $form->settings ?? $this->getDefaultSettings([]),
                $data['settings']
            );
        }

        $form->update($data);
        
        // Clear any cached form data
        $this->clearFormCache($form);

        return $form->fresh();
    }

    /**
     * Delete a lead form.
     *
     * @param LeadForm $form
     * @return bool
     */
    public function delete(LeadForm $form): bool
    {
        // Clear any cached form data
        $this->clearFormCache($form);

        return $form->delete();
    }

    /**
     * Generate embed code for a form.
     *
     * @param LeadForm $form
     * @return string
     */
    public function generateEmbedCode(LeadForm $form): string
    {
        $scriptUrl = route('lead-forms.script', ['uuid' => $form->uuid]);
        
        return sprintf(
            '<div id="lead-form-%s"></div><script src="%s" defer></script>',
            $form->uuid,
            $scriptUrl
        );
    }

    /**
     * Get default settings for a form.
     *
     * @param array $customSettings
     * @return array
     */
    protected function getDefaultSettings(array $customSettings): array
    {
        $defaults = [
            'redirect_url' => '',
            'success_message' => 'Thank you for your submission!',
            'email_notification' => true,
            'auto_responder' => false,
            'captcha_enabled' => true,
            'submit_button_text' => 'Submit',
            'form_class' => 'lead-form',
            'input_class' => 'form-input',
            'label_class' => 'form-label',
            'button_class' => 'form-button',
            'layout' => 'vertical',
            'spacing' => 'normal',
            'required_mark' => '*',
            'hide_labels' => false,
            'placeholder_labels' => false
        ];

        return array_merge($defaults, $customSettings);
    }

    /**
     * Clear cached form data.
     *
     * @param LeadForm $form
     * @return void
     */
    protected function clearFormCache(LeadForm $form): void
    {
        Cache::tags(['lead-forms', "form-{$form->id}"])->flush();
    }

    /**
     * Validate form structure.
     *
     * @param array $fields
     * @return array
     */
    public function validateFormStructure(array $fields): array
    {
        $errors = [];
        $validFields = [];

        foreach ($fields as $field) {
            if (!isset($field['type']) || !isset($field['name'])) {
                $errors[] = 'Each field must have a type and name';
                continue;
            }

            if (!$this->isValidFieldType($field['type'])) {
                $errors[] = "Invalid field type: {$field['type']}";
                continue;
            }

            $validFields[] = $this->sanitizeField($field);
        }

        return [
            'isValid' => empty($errors),
            'fields' => $validFields,
            'errors' => $errors
        ];
    }

    /**
     * Check if field type is valid.
     *
     * @param string $type
     * @return bool
     */
    protected function isValidFieldType(string $type): bool
    {
        return in_array($type, [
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
        ]);
    }

    /**
     * Sanitize field configuration.
     *
     * @param array $field
     * @return array
     */
    protected function sanitizeField(array $field): array
    {
        $defaults = [
            'label' => ucfirst($field['name']),
            'placeholder' => '',
            'required' => false,
            'validation' => [],
            'options' => [],
            'attributes' => [],
            'class' => '',
            'wrapper_class' => '',
            'help_text' => ''
        ];

        return array_merge($defaults, $field);
    }
}
