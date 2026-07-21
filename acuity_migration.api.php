<?php
/**
 * @file
 * Hooks and helpers provided by the Acuity Migration Centre.
 *
 * A migration utility plugs into the hub by registering a card
 * (hook_acuity_migration_group_info) in a platform category; the module that
 * represents a platform declares that category (hook_acuity_migration_category_info).
 * The hub renders the dashboard from these; it holds no per-platform knowledge
 * itself.
 */

/**
 * Register one or more migration utilities as dashboard cards.
 *
 * Each utility returns a keyed array of card definitions. The card links to the
 * utility's own landing page; the hub groups it under its declared category.
 *
 * @return array
 *   An array keyed by a unique machine name, each value an array of:
 *   - title: (string) The card title.
 *   - description: (string) One line describing what the utility does. Shown on
 *     the card; this is the text a site builder reads to choose a tool.
 *   - url: (string) Internal path to the utility's landing page.
 *   - category: (string) The platform category machine name this utility belongs
 *     to (e.g. 'wordpress'). Must be a category some module declares in
 *     hook_acuity_migration_category_info(); an unknown category falls back to
 *     the first declared one so the card is never lost.
 *   - weight: (int, optional) Order within the category. Lower is earlier.
 *   - export_tables: (array, optional) Platform-specific extra data other modules
 *     may consume — e.g. acuity_wpmc reads this from WordPress utilities to build
 *     its "which tables to export" helper. Ignored by the hub itself.
 *
 * @see hook_acuity_migration_category_info()
 * @see acuity_migration_get_tools()
 */
function hook_acuity_migration_group_info() {
  return array(
    'myimporter' => array(
      'title' => t('My Importer'),
      'description' => t('Import widgets from the source into Backdrop.'),
      'url' => 'admin/config/acuity-migration/wordpress/myimporter',
      'category' => 'wordpress',
      'weight' => 0,
    ),
  );
}

/**
 * Declare one or more platform categories for the dashboard.
 *
 * The hub declares no categories itself: a platform appears on the dashboard
 * only because the module representing it says so. Typically the module that
 * owns a platform's connection/setup declares its category (acuity_wpmc declares
 * 'wordpress'). Categories with no registered utilities still render, as a
 * "no utilities installed yet" placeholder.
 *
 * @return array
 *   An array keyed by category machine name, each value an array of:
 *   - title: (string) The section heading, e.g. t('WordPress Migrations').
 *   - description: (string, optional) One line describing the platform section.
 *   - weight: (int, optional) Order of the section on the dashboard.
 *
 * @see hook_acuity_migration_group_info()
 * @see acuity_migration_get_categories()
 */
function hook_acuity_migration_category_info() {
  return array(
    'wordpress' => array(
      'title' => t('WordPress Migrations'),
      'description' => t('A group of utilities for migrating data from a WordPress website to Backdrop.'),
      'weight' => 0,
    ),
  );
}

/**
 * Example: render the shared prerequisite checklist on a utility's Overview tab.
 *
 * Not a hook — this is the one shared "smart" widget the hub provides. Each
 * utility supplies its own facts; the hub renders them consistently. Optional
 * steps render muted, never as a red incomplete, so a tool a site does not need
 * never nags.
 *
 * @see acuity_migration_checklist()
 */
function acuity_migration_example_overview() {
  $connected = function_exists('acuity_wpmc_get_database') && acuity_wpmc_get_database();
  return acuity_migration_checklist(array(
    array(
      'label' => t('Source connection'),
      'state' => $connected ? 'done' : 'todo',
      'link' => array('title' => t('Set up connection'), 'href' => 'admin/config/acuity-migration/wordpress/centre'),
    ),
    array(
      'label' => t('Content imported'),
      'state' => 'todo',
      'description' => t('0 so far'),
    ),
  ));
}
