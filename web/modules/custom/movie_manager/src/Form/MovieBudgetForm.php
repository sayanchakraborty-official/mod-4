<?php

declare(strict_types=1);

namespace Drupal\movie_manager\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure movie_manager settings for this site.
 */
final class MovieBudgetForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'movie_manager_movie_budget';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['movie_manager.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config('movie_manager.settings');

    $form['budget'] = [
      '#type' => 'number',
      '#title' => $this->t('Budget-friendly amount'),
      '#required' => TRUE,
      '#min' => 0,
      '#default_value' => $config->get('budget') ?? 0,
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('movie_manager.settings')
      ->set('budget', $form_state->getValue('budget'))
      ->save();
    parent::submitForm($form, $form_state);
  }

}
