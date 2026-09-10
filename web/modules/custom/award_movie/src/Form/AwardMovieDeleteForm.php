<?php

namespace Drupal\award_movie\Form;

use Drupal\Core\Entity\EntityConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;

/**
 * Provides a form for deleting an Award Movie entity.
 *
 * Extends EntityConfirmFormBase to generate a standardized Drupal
 * confirmation page before executing entity deletion.
 */
class AwardMovieDeleteForm extends EntityConfirmFormBase {

  /**
   * {@inheritdoc}
   *
   * Returns the question text displayed at the top of the confirmation form.
   */
  public function getQuestion(): string {
    return $this->t(
      "Are you sure you want to delete %label ?",
      [
        '%label' => $this->entity->label(),
      ]
    );
  }

  /**
   * {@inheritdoc}
   *
   * Defines the URL the user is redirected to if they click "Cancel".
   */
  public function getCancelUrl(): Url {
    // Redirects to the award movie entity collection/list page.
    return new Url('entity.award_movie.collection');
  }

  /**
   * {@inheritdoc}
   *
   * Defines the text displayed on the main confirmation submit button.
   */
  public function getConfirmText() {
    return $this->t('Delete');
  }

  /**
   * {@inheritdoc}
   *
   * Handles the submission of the form and executes entity deletion.
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    // Cache the entity label before deleting the object.
    $label = $this->entity->label();

    // Permanently remove the entity from the database.
    $this->entity->delete();

    // Display a success message to the user.
    $this->messenger()->addStatus(
      $this->t('%label has been deleted.', [
        '%label' => $label,
      ])
    );

    // Redirect the user back to the collection page upon completion.
    $form_state->setRedirect('entity.award_movie.collection');
  }

}
