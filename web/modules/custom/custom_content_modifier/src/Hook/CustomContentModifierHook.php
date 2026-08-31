<?php

/**
 * @file
 * Implements the form alter hook and content modifier hook.
 */

namespace Drupal\custom_content_modifier\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides hook implementations for the custom_content_modifier module.
 *
 * forms and alter custom module messages.
 */
class CustomContentModifierHook {

    /**
     * Implements hook_form_alter().
     *
     * Detects if the current form is the Basic Page node creation/edit form
     * and modifies the primary submit button text.
     *
     * @param array $form
     *   Nested array of form elements that comprise the form.
     * @param \Drupal\Core\Form\FormStateInterface $form_state
     *   The current state of the form.
     * @param string $form_id
     *   String representing the name of the form itself.
     */
    #[Hook('form_alter')]
    public function formAlter(array &$form, FormStateInterface $form_state, string $form_id): void {
        // Target only the Basic Page node form configuration.
        if ($form_id === 'node_basic_page_form') {
            $form['actions']['submit']['#value'] = t('Hello Custom');
        }
    }

    /**
     * Implements hook_hello_world_message_alter().
     *
     * Modifies the default message string passed by the hello_world module
     * to inject custom branding text.
     *
     * @param string $message
     *   The message string being altered, passed by reference.
     */
    #[Hook('hello_world_message_alter')]
    public function helloWorldMessageAlter(string &$message): void {
        $message = 'Hello From custom module';
    }
}
