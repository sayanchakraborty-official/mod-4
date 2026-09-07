<?php

namespace Drupal\hello_world\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;

/**
 * Handles custom form and login hook logic for the Hello World module.
 */
class CustomWelcomeHooks {

    /**
     * Implements hook_form_alter().
     *
     * Targets the user login form to inject custom submission behavior.
     *
     * @param array $form
     *   An associative array containing the structure of the form.
     * @param \Drupal\Core\Form\FormStateInterface $form_state
     *   The current state of the form.
     * @param string $form_id
     *   The unique string identifying the form.
     */
    #[Hook('form_alter')]
    public function formUserLoginFormAlter(
        array &$form,
        FormStateInterface $form_state, 
        string $form_id,
    ): void {
        // Exit early if this is not the user login form.
        if ($form_id !== 'user_login_form') {
            return;
        }

        // Append our custom submission handler to the form's submit actions.
        $form['#submit'][] = [self::class, 'loginSubmit'];
    }

    /**
     * Custom submit handler for the user login form.
     *
     * Redirects users to the Hello World dashboard route upon successful authentication.
     *
     * @param array $form
     *   An associative array containing the structure of the form.
     * @param \Drupal\Core\Form\FormStateInterface $form_state
     *   The current state of the form.
     */
    public static function loginSubmit(
        array &$form,
        FormStateInterface $form_state,
    ): void {
        // Redirect the user to the dashboard route.
        $form_state->setRedirect('hello_world.dashboard');
    }
}
