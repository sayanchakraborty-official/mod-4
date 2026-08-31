<?php
namespace Drupal\hello_world\Access;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Session\AccountInterface;

class CampaignAccessCheck {
    public function access(AccountInterface $account){
        if($account->hasPermission('access the custom page')){
            return AccessResult::allowed();
        }
        return AccessResult::forbidden();
    }
}