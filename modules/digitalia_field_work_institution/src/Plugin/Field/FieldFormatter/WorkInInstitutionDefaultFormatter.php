<?php

declare(strict_types=1);

namespace Drupal\digitalia_field_work_institution\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\digitalia_field_work_institution\Plugin\Field\FieldType\WorkInInstitutionItem;

/**
 * Plugin implementation of the 'digitalia_field_work_institution_default' formatter.
 *
 * @FieldFormatter(
 *   id = "digitalia_field_work_institution_default",
 *   label = @Translation("Default"),
 *   field_types = {"digitalia_field_work_institution"},
 * )
 */
final class WorkInInstitutionDefaultFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode): array {
    $element = [];

    foreach ($items as $delta => $item) {
      $parts = [];

      if ($item->institution) {
        $parts['institution'] = $item->institution;
      }

      if ($item->timespan) {
        $parts['timespan'] = $item->timespan;
      }

      if ($item->position) {
        $allowed_values = WorkInInstitutionItem::allowedPositionValues();
        $parts['position'] = $allowed_values[$item->position];
      }

      if (!$parts) {
        continue;
      }

      $element[$delta] = [
        '#type' => 'container',
        '#attributes' => [
          'class' => [
            'container-inline',
            'digitalia-field-work-institution-formatter',
          ],
        ],
      ];

      $is_first = TRUE;
      foreach ($parts as $key => $value) {
        $element[$delta][$key] = [
          '#markup' => $value,
          '#prefix' => ($is_first ? '' : '<span class="delimiter">, </span>') . '<span class="' . $key . '">',
          '#suffix' => '</span>',
        ];
        $is_first = FALSE;
      }
    }

    return $element;
  }

}
