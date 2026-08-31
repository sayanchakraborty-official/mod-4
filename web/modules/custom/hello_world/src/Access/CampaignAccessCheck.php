<?php

namespace Drupal\hello_world\Access;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Session\AccountInterface;

/**
 * Checks access permissions for campaign-related routes.
 */
class CampaignAccessCheck {

    /**
     * Checks custom permission routing access for the account.
     *
     * @param \Drupal\Core\Session\AccountInterface $account
     *   The currently logged-in user account to evaluate.
     *
     * @return \Drupal\Core\Access\AccessResultInterface
     *   The access result requirement (allowed or forbidden).
     */
    public function access(AccountInterface $account) {
        // Grant access if the user has the explicit custom permission string.
        if ($account->hasPermission('access the custom page')) {
            return AccessResult::allowed();
        }

        // Explicitly deny access for all other users.
        return AccessResult::forbidden();
    }
}
