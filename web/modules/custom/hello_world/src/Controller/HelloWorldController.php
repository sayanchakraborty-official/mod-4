<?php

namespace Drupal\hello_world\Controller;


/**
 * @file
 * Implements HelloWorldController
 */


use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\hello_world\Service\PrintService;
use Drupal\Core\Session\AccountProxyInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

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
        #[Autowire(service: 'hello_world.print_service')]
        PrintService $printService,
        AccountProxyInterface $current_user
    ) {
        $this->moduleHandler = $module_handler;
        $this->printService = $printService;
        $this->currentUser = $current_user;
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

        $build = [
            '#markup' => $message
        ];

        return $build;
    }

    /**
     * Displays the value in passed in the parameter
     *
     * @return void
     */

    public function campeign($value){
        return [
            '#markup' => '<h3>Your value is </h3> ' .$value 
        ];
    }
}
