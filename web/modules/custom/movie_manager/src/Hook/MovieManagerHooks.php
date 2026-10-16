<?php

namespace Drupal\movie_manager\Hook;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\Display\EntityViewDisplayInterface;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Provides hooks for the Movie Manager module.
 */
final class MovieManagerHooks {

  use StringTranslationTrait;

  /**
   * The configuration factory service.
   *
   * We use this service to read the budget stored in
   * movie_manager.settings configuration.
   */
  public function __construct(
    private readonly ConfigFactoryInterface $configFactory,
  ) {
  }

  /**
     * Implements hook_entity_view_alter().
     *
     * This hook is called when Drupal is preparing an entity
     * to be displayed.
     *
     * We use it to add our budget message to Movie nodes.
     */
  #[Hook('entity_view_alter')]
  public function entityViewAlter(
    array &$build,
    EntityInterface $entity,
    EntityViewDisplayInterface $display,
  ): void {
    /*
     * We only want this logic to run for Movie nodes.
     *
     * getEntityTypeId() tells us the entity type.
     * bundle() tells us which content type/bundle it belongs to.
     *
     * If this is not a Movie node, stop immediately.
     */
    if (
      $entity->getEntityTypeId() !== 'node' ||
      $entity->bundle() !== 'movie'
    ) {
      return;
    }
    /*
     * Get the budget amount from our configuration.
     *
     * The configuration is:
     *
     * movie_manager.settings
     *       └── budget
     *
     * For example:
     *
     * budget: 500
     */
    $budget = $this->configFactory
      ->get('movie_manager.settings')
      ->get('budget');
    /*
     * Get the Movie Price from the current Movie node.
     *
     * field_movie_price is the machine name of the
     * Movie Price field created in Task 1.
     *
     * ->value gives us the actual value stored in the field.
     */
    $movie_price = $entity
      ->get('field_movie_price')
      ->value;
    /*
     * Compare the configured budget with the Movie Price.
     */
    if ($budget > $movie_price) {
      $message = $this->t('The movie is under budget');
    }
    elseif ($budget < $movie_price) {
      $message = $this->t('The movie is over budget');
    }
    else {
      $message = $this->t('The movie is within budget');
    }
    /*
     * Add our message to the Movie node's render array.
     *
     * #plain_text safely displays the text.
     *
     * A negative weight makes the message appear near
     * the top of the node.
     */
    $build['movie_budget_message'] = [
      '#plain_text' => $message,
      '#weight' => -100,
    /*
       * Tell Drupal that this output depends on the
       * movie_manager.settings configuration.
       *
       * If the budget changes, Drupal can invalidate
       * the cached output and rebuild the message.
       */
      '#cache' => [
        'tags' => [
          'config:movie_manager.settings',
        ],
      ],
    ];
  }

}
