<?php

namespace Drupal\award_movie\Entity;

use Drupal\Core\Config\Entity\ConfigEntityBase;
use Drupal\Core\Entity\Attribute\ConfigEntityType;
use Drupal\Core\Entity\EntityDeleteForm;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\award_movie\AwardMovieInterface;
use Drupal\award_movie\AwardMovieListBuilder;
use Drupal\award_movie\Form\AwardMovieForm;

/**
 * Defines the award movie entity type.
 */
#[ConfigEntityType(
  id: 'award_movie',
  label: new TranslatableMarkup('Award movie'),
  label_collection: new TranslatableMarkup('Award movies'),
  label_singular: new TranslatableMarkup('award movie'),
  label_plural: new TranslatableMarkup('award movies'),
  config_prefix: 'award_movie',
  entity_keys: [
    'id' => 'id',
    'label' => 'label',
    'uuid' => 'uuid',
  ],
  handlers: [
    'list_builder' => AwardMovieListBuilder::class,
    'form' => [
      'add' => AwardMovieForm::class,
      'edit' => AwardMovieForm::class,
      'delete' => EntityDeleteForm::class,
    ],
  ],
  links: [
    'collection' => '/admin/structure/award-movie',
    'add-form' => '/admin/structure/award-movie/add',
    'edit-form' => '/admin/structure/award-movie/{award_movie}',
    'delete-form' => '/admin/structure/award-movie/{award_movie}/delete',
  ],
  admin_permission: 'administer award_movie',
  label_count: [
    'singular' => '@count award movie',
    'plural' => '@count award movies',
  ],
  config_export: [
    'id',
    'label',
    "year",
    "movie",
  ],
)]
final class AwardMovie extends ConfigEntityBase implements AwardMovieInterface {

  /**
   * The example ID.
   */
  protected string $id;

  /**
   * The example label.
   */
  protected string $label;

  /**
   * Award year.
   *
   * @var int
   */
  protected int $year = 0;

  /**
   * Movie name.
   *
   * @var string
   */
  protected string $movie = '';

  /**
   * Get the award years.
   */
  public function getYear(): int {
    return $this->year;
  }

  /**
   * Get the award years.
   */
  public function getMovie(): string {
    return $this->movie;
  }

}
