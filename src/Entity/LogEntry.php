<?php

declare(strict_types=1);

namespace Drupal\dhcr_logs\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;

/**
 * @ContentEntityType(
 *   id = "dhcr_log_entry",
 *   label = @Translation("DHCR log entry"),
 *   label_collection = @Translation("DHCR log entries"),
 *   handlers = {
 *     "list_builder" = "Drupal\dhcr_logs\ListBuilder\DhcrLogListBuilder",
 *     "form" = {
 *       "add" = "Drupal\dhcr_logs\Form\LogEntryForm",
 *       "edit" = "Drupal\dhcr_logs\Form\LogEntryForm",
 *       "delete" = "Drupal\Core\Entity\ContentEntityDeleteForm"
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\AdminHtmlRouteProvider"
 *     },
 *     "access" = "Drupal\dhcr_logs\Access\DhcrLogAccessControlHandler"
 *   },
 *   base_table = "dhcr_log_entry",
 *   admin_permission = "administer dhcr logs",
 *   entity_keys = {
 *     "id" = "id",
 *     "label" = "message",
 *     "uuid" = "uuid"
 *   },
 *   links = {
 *     "canonical" = "/admin/reports/dhcr-logs/{dhcr_log_entry}",
 *     "collection" = "/admin/reports/dhcr-logs",
 *     "add-form" = "/admin/reports/dhcr-logs/add",
 *     "edit-form" = "/admin/reports/dhcr-logs/{dhcr_log_entry}/edit",
 *     "delete-form" = "/admin/reports/dhcr-logs/{dhcr_log_entry}/delete"
 *   }
 * )
 */
final class LogEntry extends ContentEntityBase {

  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['code'] = BaseFieldDefinition::create('integer')
      ->setLabel(t('Code'))
      ->setRequired(TRUE)
      ->setDefaultValue(10)
      ->setDisplayOptions('form', ['type' => 'number', 'weight' => 0])
      ->setDisplayConfigurable('form', TRUE);

    $fields['message'] = BaseFieldDefinition::create('string_long')
      ->setLabel(t('Message'))
      ->setRequired(TRUE)
      ->setDisplayOptions('form', ['type' => 'string_textarea', 'weight' => 1])
      ->setDisplayConfigurable('form', TRUE);

    $fields['context'] = BaseFieldDefinition::create('string_long')
      ->setLabel(t('Context (JSON/text)'))
      ->setDisplayOptions('form', ['type' => 'string_textarea', 'weight' => 2])
      ->setDisplayConfigurable('form', TRUE);

    $fields['related_course'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Related course'))
      ->setSetting('target_type', 'dhcr_course')
      ->setDisplayOptions('form', ['type' => 'entity_reference_autocomplete', 'weight' => 3])
      ->setDisplayConfigurable('form', TRUE);

    $fields['related_user'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Related user'))
      ->setSetting('target_type', 'user')
      ->setDisplayOptions('form', ['type' => 'entity_reference_autocomplete', 'weight' => 4])
      ->setDisplayConfigurable('form', TRUE);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Created'));

    return $fields;
  }

}
