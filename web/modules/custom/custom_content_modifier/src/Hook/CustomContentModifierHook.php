<?php

/**
 * @file
 * Implements the form alter hook and content modifer hook
 */

namespace Drupal\custom_content_modifier\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Form\FormStateInterface;

class CustomContentModifierHook {

    /**
     * Implements form_alter() hook
     */
    #[Hook('form_alter')]
    public function formAlter(&$form, FormStateInterface $form_state, $form_id): void {
        if ($form_id === 'node_basic_page_form') {
            $form['actions']['submit']['#value'] = t("Hello Custom");
        }
    }

    /**
     * Implement hello_world_message_alter() hook
     */
    #[Hook('hello_world_message_alter')]
    public function HelloWorldMessageAlter(&$message) {
        $message = "Hello From custom module";
    }
}
