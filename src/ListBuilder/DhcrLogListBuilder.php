<?php

declare(strict_types=1);

namespace Drupal\dhcr_logs\ListBuilder;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;

final class DhcrLogListBuilder extends EntityListBuilder {

  public function buildHeader(): array {
    $header['id'] = $this->t('ID');
    $header['code'] = $this->t('Code');
    $header['message'] = $this->t('Message');
    $header['created'] = $this->t('Created');
    return $header + parent::buildHeader();
  }

  public function buildRow(EntityInterface $entity): array {
    $row['id'] = $entity->id();
    $row['code'] = $entity->get('code')->value;
    $row['message'] = $entity->toLink((string) $entity->get('message')->value, 'edit-form');
    $row['created'] = \Drupal::service('date.formatter')->format((int) $entity->get('created')->value, 'short');
    return $row + parent::buildRow($entity);
  }

}
