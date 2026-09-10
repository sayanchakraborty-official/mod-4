<?php

namespace Drupal\print_username\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountProxyInterface;

/**
 * Controller for rendering the current logged-in user's name.
 *
 * ControllerBase provides helper methods like $this->t() for translation.
 */
class PrintUserName extends ControllerBase {

  /**
   * The current user session service.
   *
   * @var \Drupal\Core\Session\AccountProxyInterface
   */
  protected $currentUser;

  /**
   * The entity type manager service for loading entity data (like Users, Nodes, etc.).
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * Constructs a PrintUserName controller instance.
   *
   * Uses Dependency Injection to inject core Drupal services instead of using \Drupal::service().
   *
   * @param \Drupal\Core\Session\AccountProxyInterface $current_user
   *   The current user service (holds active session data).
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager service (used to interact with storage handlers).
   */
  public function __construct(
    AccountProxyInterface $current_user,
    EntityTypeManagerInterface $entity_type_manager,
  ) {
    // Assign the injected services to protected class properties for reusability.
    $this->currentUser = $current_user;
    $this->entityTypeManager = $entity_type_manager;
  }

  /**
   * Gets the display name of the currently logged-in user.
   *
   * @return array
   *   A Drupal render array containing the username markup and caching metadata.
   */
  public function getName() {
    // 1. Get the unique User ID (UID) of the currently active session.
    // Note: Returns 0 if the visitor is an unauthenticated "Anonymous" guest.
    $uid = $this->currentUser->id();

    /** @var \Drupal\user\UserInterface|null $user */
    // 2. Load the full User entity from the database using the Entity Type Manager.
    $user = $this->entityTypeManager
      ->getStorage('user')
      ->load($uid);

    // 3. Fallback handle: If the user entity fails to load (e.g., Anonymous user or deleted account).
    if (!$user) {
      return [
        '#markup' => $this->t('Anonymous'),
      ];
    }

    // 4. Return a render array with the display name and essential cache settings.
    return [
      // Output the official display name (respects custom username overrides if configured).
      '#markup' => $user->getDisplayName(),

      // Caching logic:
      '#cache' => [
        // Automatically clears the cache if this specific user account entity is modified.
        'tags' => $user->getCacheTags(),
        // Tells Drupal's render cache to vary the output per logged-in user session.
        'contexts' => ['user'],
      ],
    ];
  }

}
