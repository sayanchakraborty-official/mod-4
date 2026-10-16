<?php

declare(strict_types=1);

namespace Drupal\event_manager\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\event_manager\Service\EventStatistics;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Returns responses for Event manager routes.
 *
 * Displays count of Events base on year , quarter , event types.
 */
final class EventDashboardController extends ControllerBase {

  /**
   * Inject the statistics service.
   */
  public function __construct(protected EventStatistics $statistics) {
  }

  /**
   * Create the controller using Drupal's service container.
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('event_manager.statistics')
    );
  }

  /**
   * Build the dashboard with event statistics.
   */
  public function dashboard(): array {
    $yearlyCount = $this->statistics->getYearlyCounts();
    $quarterlyCount = $this->statistics->getQuarterlyCounts();
    $typeCount = $this->statistics->getTypeCounts();

    $yearlyItems = [];
    $quarterlyItems = [];
    $typeItems = [];

    // Format yearly statistics for the item list.
    foreach ($yearlyCount as $row) {
      $yearlyItems[] = $row->year . ' → ' . $row->event_count . ' events';
    }

    // Format quarterly statistics for the item list.
    foreach ($quarterlyCount as $row) {
      $quarterlyItems[] = $row->year . ' Q' . $row->quarter . ' → ' . $row->event_count . ' events';
    }

    // Format event type statistics for the item list.
    foreach ($typeCount as $row) {
      $typeItems[] = $row->event_type . ' → ' . $row->event_count . ' events';
    }

    return [
      '#type' => 'container',
      'yearly_title' => [
        '#markup' => '<h2>Yearly Counts</h2>',
      ],
      'yearly' => [
        '#theme' => 'item_list',
        '#items' => $yearlyItems,
      ],
      'quarterly_title' => [
        '#markup' => '<h2>Quarterly Counts</h2>',
      ],
      'quarterly' => [
        '#theme' => 'item_list',
        '#items' => $quarterlyItems,
      ],
      'type_title' => [
        '#markup' => '<h2>Events by Type</h2>',
      ],
      'types' => [
        '#theme' => 'item_list',
        '#items' => $typeItems,
      ],
      // Invalidate the dashboard when nodes change.
      '#cache' => [
        'tags' => ['node_list'],
      ],
    ];
  }

}
