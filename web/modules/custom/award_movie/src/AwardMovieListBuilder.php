<?php

declare(strict_types=1);

namespace Drupal\award_movie;

use Drupal\Core\Config\Entity\ConfigEntityListBuilder;
use Drupal\Core\Entity\EntityInterface;

/**
 * Provides a listing of award movies.
 */
final class AwardMovieListBuilder extends ConfigEntityListBuilder {

  /**
   * {@inheritdoc}
   */
  public function buildHeader(): array {
    $header['label'] = $this->t('Name');
    $header['year'] = $this->t('Year');
    $header['movie'] = $this->t('Movie');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity): array {
    /** @var \Drupal\award_movie\AwardMovieInterface $entity */
    $row = [];
    $row['label'] = $entity->label();
    $row['year'] = $entity->getYear();
    $row['movie'] = $entity->getMovie();
    return $row + parent::buildRow($entity);
  }

}
