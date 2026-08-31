<?php

/**
 * @file
 * Implements HelloWorldController
 */

namespace Drupal\hello_world\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\hello_world\Service\PrintService;
use Drupal\Core\Session\AccountProxyInterface;

/**
 * Controller for the Hello World dashboard.
 */
class HelloWorldController extends ControllerBase {

    /**
     * The module handler service 
     * @var \Drupal\Core\Extension\ModuleHandlerInterface
     */
    protected $moduleHandler;

    /**
     * The print service  
     *
     * @var \Drupal\hello_world\Service\PrintService;
     */
    protected $printService;
    /**
     * The current user service.
     *
     * @var \Drupal\Core\Session\AccountProxyInterface
     */
    protected $currentUser;


    /**
     * Hello world controller 
     * @param \Drupal\Core\Extension\ModuleHandlerInterface $module_handler
     *   The module handler service.
     * 
     * @param \Drupal\Core\Session\AccountProxyInterface $current_user
     *   The current user service.
     */
    public function __construct(
        ModuleHandlerInterface $module_handler,
        PrintService $printService,
        AccountProxyInterface $current_user
    ) {
        $this->moduleHandler = $module_handler;
        $this->printService = $printService;
        $this->currentUser = $current_user;
    }

    /**
     * {@inheritDoc}
     */
    public static function create(ContainerInterface $container) {
        return new static(
            $container->get('module_handler'),
            $container->get('hello_world.print_service'),
            $container->get('current_user')
        );
    }
    /**
     * Displays the dashboard with an alterable welcome message.
     *
     * @return array
     *   A render array representing the dashboard content.
     */
    public function dashboard() {
        $name = $this->currentUser->getDisplayName();
        $message = $this->printService->hello($name);
        // $this->moduleHandler->alter('hello_world_message', $message);

        $build = [
            '#markup' => $message
        ];

        return $build;
    }

    public function campeign($value){
        return [
            '#markup' => '<h3>Your value is </h3> ' .$value 
        ];
    }
}
