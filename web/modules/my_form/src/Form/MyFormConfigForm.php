<?php

/**
 * @file
 * Implement Config form
 */

namespace Drupal\my_form\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Override;

class MyFormConfigForm extends ConfigFormBase {
    /**
     * Schema Variable
     */
    const CONFIG = 'my_form.schema';

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function getFormId() {
        return 'my_form_settings';
    }

    /** 
     * {@inheritDoc}
     */
    #[Override]
    protected function getEditableConfigNames() {
        return [
            static::CONFIG
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function buildForm(array $form, FormStateInterface $form_state) {
        $config = $this->config(static::CONFIG);

        $form['default_name'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Default Full Name'),
            '#description' => $this->t('Provide a fallback name if a user leaves theirs blank.'),
            '#default_value' => $config->get('default_name') ?? '',
            '#size' => 50,
        ];

        $form['allowed_gender_options'] = [
            '#type' => 'checkboxes',
            '#title' => $this->t('Enabled Gender Radio Options'),
            '#description' => $this->t('Select which genders appear on the public registration form.'),
            '#options' => [
                'Male' => $this->t('Male'),
                'Female' => $this->t('Female'),
                'Others' => $this->t('Others'),
            ],
            // Filter out unchecked entries from the array representation
            '#default_value' => $config->get('allowed_gender_options') ?? ['Male', 'Female', 'Others'],
        ];

        return parent::buildForm($form, $form_state);
    }

    /**
     *{@inheritDoc}
     */
    #[Override]
    public function submitForm(array &$form, FormStateInterface $form_state) {
        $this->config(static::CONFIG)
            ->set('default_name', $form_state->getValue('default_name'))
            ->set('allowed_gender_options', array_filter($form_state->getValue('allowed_gender_options')))
            ->save();

        parent::submitForm($form, $form_state);
    }
}
