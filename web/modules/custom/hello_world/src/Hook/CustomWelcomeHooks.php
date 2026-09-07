<?php

namespace Drupal\hello_world\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;

class CustomWelcomeHooks {

    #[Hook('form_alter')]
    public function formUserLoginFormAlter(
        array &$form,
        FormStateInterface $form_state, 
        string $form_id,
    ): void {
        if ($form_id !== 'user_login_form') {
            return;
        }

        $form['#submit'][] = [self::class, 'loginSubmit'];
    }

    public static function loginSubmit(
        array &$form,
        FormStateInterface $form_state,
    ): void {
        $form_state->setRedirect('hello_world.dashboard');
    }
}
