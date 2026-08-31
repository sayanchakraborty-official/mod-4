<?php

namespace Drupal\hello_world\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

class RoutingSubscriber extends RouteSubscriberBase {
    protected function alterRoutes(RouteCollection $collection) {
        if ($route = $collection->get('hello_world.dashboard')) {
            $route->setRequirement(
                '_role',
                'administrator'
            );
        }
    }
}
