<?php

namespace Drupal\event_manager\Service;

use Drupal\Core\Database\Connection;

/**
 * Provides statistics for event content.
 *
 * Queries event nodes and their fields to calculate
 * yearly, quarterly, and event type counts.
 */
class EventStatistics {

  /**
   * Inject the database connection.
   */
  public function __construct(protected Connection $database) {
  }

  /**
   * Get the number of events grouped by year.
   */
  public function getYearlyCounts(): array {
    $query = $this->database->select('node_field_data', 'n');

    $query->join(
      'node__field_event_date',
      'd',
      'n.nid = d.entity_id'
    );

    $query->condition('n.type', 'event');

    // Extract the year from the event date.
    $query->addExpression(
      'YEAR(d.field_event_date_value)',
      'year'
    );

    $query->addExpression(
      'COUNT(*)',
      'event_count'
    );

    $query->groupBy('year');
    $query->orderBy('year', 'ASC');

    return $query->execute()->fetchAll();
  }

  /**
   * Get the number of events grouped by year and quarter.
   */
  public function getQuarterlyCounts(): array {
    $query = $this->database->select('node_field_data', 'n');

    $query->join(
      'node__field_event_date',
      'd',
      'n.nid = d.entity_id'
    );

    $query->condition('n.type', 'event');

    // Extract year and quarter from the event date.
    $query->addExpression(
      'YEAR(d.field_event_date_value)',
      'year'
    );

    $query->addExpression(
      'QUARTER(d.field_event_date_value)',
      'quarter'
    );

    $query->addExpression(
      'COUNT(*)',
      'event_count'
    );

    $query->groupBy('year');
    $query->groupBy('quarter');

    $query->orderBy('year', 'ASC');
    $query->orderBy('quarter', 'ASC');

    return $query->execute()->fetchAll();
  }

  /**
   * Get the number of events grouped by event type.
   */
  public function getTypeCounts(): array {
    $query = $this->database->select('node_field_data', 'n');

    $query->join(
      'node__field_event_type',
      'et',
      'n.nid = et.entity_id'
    );

    // Join the taxonomy term to get its name.
    $query->join(
      'taxonomy_term_field_data',
      't',
      'et.field_event_type_target_id = t.tid'
    );

    $query->condition('n.type', 'event');

    $query->addField('t', 'name', 'event_type');

    $query->addExpression(
      'COUNT(*)',
      'event_count'
    );

    $query->groupBy('t.tid');
    $query->groupBy('t.name');

    $query->orderBy('t.name', 'ASC');

    return $query->execute()->fetchAll();
  }

}
