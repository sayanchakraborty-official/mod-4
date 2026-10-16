<?php

declare(strict_types=1);

namespace Drupal\movie_manager\EventSubscriber;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\node\NodeInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ViewEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Provides a subscriber for Movie node views.
 */
final class MovieBudgetSubscriber implements EventSubscriberInterface {

  use StringTranslationTrait;

  /**
   * Constructs a MovieBudgetSubscriber object.
   */
  public function __construct(private readonly ConfigFactoryInterface $configFactory) {
  }

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // Run before Drupal's main-content subscriber turns the render array into
    // a response.
    return [KernelEvents::VIEW => ['onView', 10]];
  }

  /**
   * Handles the kernel.view event.
   */
  public function onView(ViewEvent $event): void {

    // Getting the Attribute from Req.
    $request = $event->getRequest();
    $node = $request->attributes->get('node');

    // Validating the Node.
    // @phpstan-ignore-next-line -- NodeInterface is a Drupal core class not visible to PHPStan in this environment.
    if (!$node instanceof NodeInterface) {
      return;
    }

    if ($node->bundle() !== 'movie') {
      return;
    }

    // Getting the controller result.
    $build = $event->getControllerResult();

    // Validating the controller result.
    if (!is_array($build)) {
      return;
    }

    // Getting Budget and Price.
    $budget = $this->configFactory
      ->get('movie_manager.settings')
      ->get('budget');

    $moviePrice = $node
      ->get('field_movie_price')
      ->value;

    // The Movie Price field is decimal, so do not truncate its fractional
    // portion before comparing it with the configured budget.
    $budget = (float) $budget;
    $moviePrice = (float) $moviePrice;

    // Compare the budget with the Movie price and compute the difference.
    $difference = abs($budget - $moviePrice);

    if ($budget > $moviePrice) {
      $message = $this->t(
        'The movie is under budget by @amount',
        [
          '@amount' => $difference,
        ]
      );
    }
    elseif ($budget < $moviePrice) {
      $message = $this->t(
        'The movie is over budget by @amount',
        [
          '@amount' => $difference,
        ]
          );
    }
    else {
      $message = $this->t('The movie is within budget');
    }

    // Add the message to the Movie render array.
    $build['movie_budget_message'] = [
      '#type' => 'container',
      '#attributes' => [
        'class' => ['movie-budget-message'],
      ],
      'message' => [
        '#plain_text' => $message,
      ],
      '#weight' => -100,
      '#cache' => [
        'tags' => [
          'config:movie_manager.settings',
        ],
      ],
    ];

    // Put the modified render array back.
    $event->setControllerResult($build);
  }

}
