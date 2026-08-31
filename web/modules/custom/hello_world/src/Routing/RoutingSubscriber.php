<?php

namespace Drupal\hello_world\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

/**
 * Alters existing routes to dynamically .
 */
class RoutingSubscriber extends RouteSubscriberBase {
    
    /**
     * Modifies the hello_world.dashboard route to restrict access.
     *
     * @param \Symfony\Component\Routing\RouteCollection $collection
     *   The collection of all registered system routes.
     */
    protected function alterRoutes(RouteCollection $collection) {
        // Retrieve the specific hello_world dashboard route from the system.
        if ($route = $collection->get('hello_world.dashboard')) {
            // Lock down the route so only users with the administrator role can access it.
            $route->setRequirement(
                '_role',
                'administrator'
            );
        }
    }
}
