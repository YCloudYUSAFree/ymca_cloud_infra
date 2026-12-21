<?php

/**
 * @file
 * Post update functions for the YMCA Cloud infra module.
 */

/**
 * Uninstalls the module: its setup work is done and it has no runtime code.
 */
function ymca_cloud_infra_post_update_uninstall_self(): void {
  \Drupal::service('module_installer')->uninstall(['ymca_cloud_infra']);
}
