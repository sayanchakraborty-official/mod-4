<?php

/**
 * @file
 * Contains \Drupal\my_form\Form\MyFormConfigForm.
 */

namespace Drupal\my_form\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Override;

/**
 * Defines a configuration form for managing administrative settings.
 *
 * This form allows administrators to set a global fallback name and configure 
 * which gender choices are rendered on public registration forms.
 */
class MyFormConfigForm extends ConfigFormBase {
    
    /**
     * The name of the configuration schema object.
     * 
     * @var string
     */
    const CONFIG = 'my_form.schema';

    /**
     * {@inheritdoc}
     */
    #[Override]
    public function getFormId(): string {
        return 'my_form_settings';
    }

    /** 
     * {@inheritdoc}
     */
    #[Override]
    protected function getEditableConfigNames(): array {
        return [
            static::CONFIG
        ];
    }

    /**
     * {@inheritdoc}
     */
    #[Override]
    public function buildForm(array $form, FormStateInterface $form_state): array {
        // Fetch mutable configuration properties.
        $config = $this->config(static::CONFIG);

        // Fallback text input field.
        $form['default_name'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Default Full Name'),
            '#description' => $this->t('Provide a fallback name if a user leaves theirs blank.'),
            '#default_value' => $config->get('default_name') ?? '',
            '#size' => 50,
        ];

        // Multi-select option toggles for registration logic.
        $form['allowed_gender_options'] = [
            '#type' => 'checkboxes',
            '#title' => $this->t('Enabled Gender Radio Options'),
            '#description' => $this->t('Select which genders appear on the public registration form.'),
            '#options' => [
                'Male' => $this->t('Male'),
                'Female' => $this->t('Female'),
                'Others' => $this->t('Others'),
            ],
            '#default_value' => $config->get('allowed_gender_options') ?? ['Male', 'Female', 'Others'],
        ];

        return parent::buildForm($form, $form_state);
    }

    /**
     * {@inheritdoc}
     */
    #[Override]
    public function submitForm(array &$form, FormStateInterface $form_state): void {
        // Persist administrative inputs to the active schema repository.
        $this->config(static::CONFIG)
            ->set('default_name', $form_state->getValue('default_name'))
            // Strip out unselected array indices before storage.
            ->set('allowed_gender_options', array_filter($form_state->getValue('allowed_gender_options')))
            ->save();

        parent::submitForm($form, $form_state);
    }
}
