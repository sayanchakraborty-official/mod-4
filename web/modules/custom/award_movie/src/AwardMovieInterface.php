<?php

declare(strict_types=1);

namespace Drupal\award_movie;

use Drupal\Core\Config\Entity\ConfigEntityInterface;

/**
 * Provides an interface defining an award movie entity type.
 */
interface AwardMovieInterface extends ConfigEntityInterface {

  /**
   * Gets the award year.
   */
  public function getYear(): int;

  /**
   * Gets the movie name.
   */
  public function getMovie(): string;

}
