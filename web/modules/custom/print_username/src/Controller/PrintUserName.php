<?php

namespace Drupal\print_username\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManager;
use Drupal\Core\Session\AccountProxyInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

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
   * @var \Drupal\Core\Entity\EntityTypeManager
   */
  protected $entityTypeManager;

  /**
   * Constructs a PrintUserName controller.
   *
   * @param \Drupal\Core\Session\AccountProxyInterface $current_user
   *   The current user service.
   * @param \Drupal\Core\Entity\EntityTypeManager $entity_type_manager
   *   The entity type manager service.
   */
  public function __construct(
    AccountProxyInterface $current_user,
    EntityTypeManager $entity_type_manager
  ) {
    $this->currentUser = $current_user;
    $this->entityTypeManager = $entity_type_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('current_user'),
      $container->get('entity_type.manager')
    );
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