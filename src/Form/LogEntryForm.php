<?php

declare(strict_types=1);

namespace Drupal\dhcr_logs\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;

final class LogEntryForm extends ContentEntityForm {

  public function save(array $form, FormStateInterface $form_state): int {
    $status = parent::save($form, $form_state);
    $form_state->setRedirectUrl($this->getEntity()->toUrl('collection'));
    return $status;
  }

}
