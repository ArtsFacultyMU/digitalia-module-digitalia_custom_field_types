<?php

declare(strict_types=1);

namespace Drupal\digitalia_custom_field_types\Plugin\Field\FieldType;

/**
 * Provides a shared list of allowed language values for field sub-fields.
 */
trait AllowedSourceIdTypeValuesTrait {

  /**
   * Returns allowed values for 'language' sub-field. ISO639-2.
   */
  public static function allowedLanguageValues(): array {
    return [];
  }

}