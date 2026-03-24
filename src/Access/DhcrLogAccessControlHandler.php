<?php

declare(strict_types=1);

namespace Drupal\dhcr_logs\Access;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;

final class DhcrLogAccessControlHandler extends EntityAccessControlHandler {

  protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account): AccessResult {
    return AccessResult::allowedIfHasPermission($account, 'administer dhcr logs');
  }

  protected function checkCreateAccess(AccountInterface $account, array $context, $entity_bundle = NULL): AccessResult {
    // Usually logs are created by code, not UI. Keep locked down.
    return AccessResult::allowedIfHasPermission($account, 'administer dhcr logs');
  }

}
