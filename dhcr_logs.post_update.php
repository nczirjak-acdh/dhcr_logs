<?php

declare(strict_types=1);

/**
 * Installs missing DHCR log entity schema after interrupted installs.
 */
function dhcr_logs_post_update_install_missing_entity_schemas(array &$sandbox): void {
  $entity_type_manager = \Drupal::entityTypeManager();
  $entity_definition_update_manager = \Drupal::entityDefinitionUpdateManager();
  $schema = \Drupal::database()->schema();

  $entity_type = $entity_type_manager->getDefinition('dhcr_log_entry', FALSE);
  if (!$entity_type) {
    return;
  }

  $base_table = (string) $entity_type->getBaseTable();
  if ($base_table !== '' && $schema->tableExists($base_table)) {
    return;
  }

  $entity_definition_update_manager->installEntityType($entity_type);
}
