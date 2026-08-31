<?php

namespace Drupal\print_username\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountProxyInterface;

class PrintUserName extends ControllerBase {

  /**
   * The current user service.
   *
   * @var \Drupal\Core\Session\AccountProxyInterface
   */
  protected $currentUser;

  /**
   * The entity type manager service.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * Constructs a PrintUserName controller.
   *
   * @param \Drupal\Core\Session\AccountProxyInterface $current_user
   *   The current user service.
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager service.
   */
  public function __construct(
    AccountProxyInterface $current_user,
    EntityTypeManagerInterface $entity_type_manager
  ) {
    $this->currentUser = $current_user;
    $this->entityTypeManager = $entity_type_manager;
  }

  /**
   * Gets the name of the currently logged-in user.
   *
   * @return array
   *   A render array containing the username.
   */
  public function getName() {
    $uid = $this->currentUser->id();

    /** @var \Drupal\user\UserInterface|null $user */
    $user = $this->entityTypeManager
      ->getStorage('user')
      ->load($uid);

    if (!$user) {
      return [
        '#markup' => $this->t('Anonymous'),
      ];
    }

    return [
      '#markup' => $user->getDisplayName(),
      '#cache' => [
        'tags' => $user->getCacheTags(),
        'contexts' => ['user'],
      ],
    ];
  }
}
